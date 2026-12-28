<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Club;
use App\Models\Product;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::active()->with(['category', 'club', 'sizes']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('season', 'like', "%{$search}%")
                    ->orWhereHas('club', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('category')));
        }

        if ($request->filled('club')) {
            $query->whereHas('club', fn ($cq) => $cq->where('slug', $request->string('club')));
        }

        if ($request->filled('season')) {
            $query->where('season', $request->string('season'));
        }

        if ($request->filled('jersey_type')) {
            $query->where('jersey_type', $request->string('jersey_type'));
        }

        if ($request->filled('size')) {
            $size = $request->string('size');
            $query->whereHas('sizes', fn ($sq) => $sq->where('size', $size)->where('stock', '>', 0));
        }

        if ($request->filled('min_price')) {
            $min = (float) $request->input('min_price');
            $query->whereRaw('COALESCE(discount_price, price) >= ?', [$min]);
        }

        if ($request->filled('max_price')) {
            $max = (float) $request->input('max_price');
            $query->whereRaw('COALESCE(discount_price, price) <= ?', [$max]);
        }

        if ($request->boolean('in_stock')) {
            $query->whereHas('sizes', fn ($sq) => $sq->where('stock', '>', 0));
        }

        $sort = $request->string('sort', 'latest')->toString();
        match ($sort) {
            'price_asc' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $clubs = Club::where('is_active', true)->orderBy('name')->get();
        $seasons = Product::active()->select('season')->distinct()->orderByDesc('season')->pluck('season');
        $sizes = ProductSize::SIZES;

        return view('user.catalog', compact('products', 'categories', 'clubs', 'seasons', 'sizes', 'sort'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->status === 'active', 404);

        $product->load(['category', 'club', 'sizes']);

        $relatedProducts = Product::active()
            ->with(['category', 'club', 'sizes'])
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('club_id', $product->club_id);
            })
            ->take(4)
            ->get();

        return view('user.product-detail', compact('product', 'relatedProducts'));
    }
}
