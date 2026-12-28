<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Club;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'club', 'sizes']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhereHas('club', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $clubs = Club::where('is_active', true)->orderBy('name')->get();
        $sizes = ProductSize::SIZES;

        return view('admin.products.create', compact('categories', 'clubs', 'sizes'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $slug = Str::slug($request->string('name'));
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . strtolower(Str::random(4));
            }

            $product = Product::create([
                'category_id' => $request->integer('category_id'),
                'club_id' => $request->integer('club_id'),
                'name' => $request->string('name')->trim(),
                'slug' => $slug,
                'sku' => strtoupper($request->string('sku')->trim()),
                'season' => $request->string('season')->trim(),
                'jersey_type' => $request->string('jersey_type'),
                'version' => $request->string('version'),
                'allow_custom_name' => $request->boolean('allow_custom_name'),
                'description' => $request->string('description')->trim(),
                'price' => $request->input('price'),
                'discount_price' => $request->filled('discount_price') ? $request->input('discount_price') : null,
                'image' => $imagePath,
                'status' => $request->string('status'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            foreach (ProductSize::SIZES as $size) {
                ProductSize::create([
                    'product_id' => $product->id,
                    'size' => $size,
                    'stock' => (int) ($request->input("stocks.{$size}", 0)),
                ]);
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk jersey berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'club', 'sizes']);

        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product): View
    {
        $product->load('sizes');
        $categories = Category::orderBy('name')->get();
        $clubs = Club::orderBy('name')->get();
        $sizes = ProductSize::SIZES;

        return view('admin.products.edit', compact('product', 'categories', 'clubs', 'sizes'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            $imagePath = $product->image;
            if ($request->hasFile('image')) {
                if ($product->image && ! str_starts_with($product->image, 'images/') && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $imagePath = $request->file('image')->store('products', 'public');
            }

            $product->update([
                'category_id' => $request->integer('category_id'),
                'club_id' => $request->integer('club_id'),
                'name' => $request->string('name')->trim(),
                'sku' => strtoupper($request->string('sku')->trim()),
                'season' => $request->string('season')->trim(),
                'jersey_type' => $request->string('jersey_type'),
                'version' => $request->string('version'),
                'allow_custom_name' => $request->boolean('allow_custom_name'),
                'description' => $request->string('description')->trim(),
                'price' => $request->input('price'),
                'discount_price' => $request->filled('discount_price') ? $request->input('discount_price') : null,
                'image' => $imagePath,
                'status' => $request->string('status'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            foreach (ProductSize::SIZES as $size) {
                ProductSize::updateOrCreate(
                    ['product_id' => $product->id, 'size' => $size],
                    ['stock' => (int) ($request->input("stocks.{$size}", 0))]
                );
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Data produk jersey berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->orderItems()->exists()) {
            $product->update(['status' => 'archived']);

            return redirect()->route('admin.products.index')
                ->with('success', 'Produk telah digunakan dalam transaksi sehingga statusnya diarsipkan agar riwayat tetap terjaga.');
        }

        if ($product->image && ! str_starts_with($product->image, 'images/') && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk jersey berhasil dihapus.');
    }
}
