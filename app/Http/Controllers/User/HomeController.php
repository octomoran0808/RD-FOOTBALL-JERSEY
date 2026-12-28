<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Club;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::where('is_active', true)->withCount(['products' => fn ($q) => $q->active()])->get();

        $clubs = Club::where('is_active', true)->where('type', 'club')->take(8)->get();
        $nationalTeams = Club::where('is_active', true)->where('type', 'national_team')->take(6)->get();

        $latestProducts = Product::active()
            ->with(['category', 'club', 'sizes'])
            ->latest()
            ->take(8)
            ->get();

        $recommendedProducts = Product::active()
            ->with(['category', 'club', 'sizes'])
            ->where('is_featured', true)
            ->take(4)
            ->get();

        $bestSellerIds = OrderItem::select('product_id', DB::raw('SUM(quantity) as sold_qty'))
            ->whereHas('order', function ($q) {
                $q->where('status', '!=', 'dibatalkan')
                    ->whereHas('payment', fn ($pq) => $pq->where('status', 'berhasil'));
            })
            ->groupBy('product_id')
            ->orderByDesc('sold_qty')
            ->take(4)
            ->pluck('product_id');

        $bestSellers = Product::active()
            ->with(['category', 'club', 'sizes'])
            ->when($bestSellerIds->isNotEmpty(), fn ($q) => $q->whereIn('id', $bestSellerIds), fn ($q) => $q->whereNotNull('discount_price'))
            ->take(4)
            ->get();

        return view('user.home', compact(
            'categories',
            'clubs',
            'nationalTeams',
            'latestProducts',
            'recommendedProducts',
            'bestSellers'
        ));
    }
}
