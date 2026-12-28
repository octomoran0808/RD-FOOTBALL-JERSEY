<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockUpdateRequest;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['club', 'sizes'])->where('status', '!=', 'archived');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereHas('sizes', fn ($sq) => $sq->where('stock', '<=', 5));
        }

        $products = $query->orderBy('name')->paginate(12)->withQueryString();
        $sizes = ProductSize::SIZES;

        return view('admin.stocks.index', compact('products', 'sizes'));
    }

    public function update(StockUpdateRequest $request, Product $product): RedirectResponse
    {
        foreach (ProductSize::SIZES as $size) {
            ProductSize::updateOrCreate(
                ['product_id' => $product->id, 'size' => $size],
                ['stock' => (int) $request->input("stocks.{$size}", 0)]
            );
        }

        return back()->with('success', "Stok ukuran untuk {$product->name} berhasil diperbarui.");
    }
}
