<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalCustomers = User::where('role', 'user')->count();
        $totalOrders = Order::count();

        $totalRevenue = Order::where('status', '!=', 'dibatalkan')
            ->whereHas('payment', fn ($q) => $q->where('status', 'berhasil'))
            ->sum('total_amount');

        $waitingPaymentCount = Order::where('status', 'menunggu_pembayaran')->count();
        $waitingVerificationCount = Payment::where('status', 'menunggu_verifikasi')->count();

        // Sales chart for last 7 days
        $startDate = Carbon::today()->subDays(6);
        $dailySales = Order::select(
            DB::raw('DATE(orders.created_at) as sale_date'),
            DB::raw('SUM(orders.total_amount) as revenue'),
            DB::raw('COUNT(orders.id) as total_orders')
        )
            ->join('payments', 'payments.order_id', '=', 'orders.id')
            ->where('payments.status', 'berhasil')
            ->where('orders.status', '!=', 'dibatalkan')
            ->whereDate('orders.created_at', '>=', $startDate)
            ->groupBy(DB::raw('DATE(orders.created_at)'))
            ->orderBy('sale_date')
            ->get()
            ->keyBy('sale_date');

        $chartLabels = [];
        $chartRevenues = [];
        $chartOrders = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $key = $date->format('Y-m-d');
            $chartLabels[] = $date->translatedFormat('d M');
            $chartRevenues[] = (float) ($dailySales[$key]->revenue ?? 0);
            $chartOrders[] = (int) ($dailySales[$key]->total_orders ?? 0);
        }

        $recentOrders = Order::with(['user', 'payment'])
            ->latest()
            ->take(6)
            ->get();

        $bestSellingProducts = OrderItem::select(
            'product_id',
            'product_name',
            'club_name',
            DB::raw('SUM(quantity) as total_sold'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->whereHas('order', function ($q) {
                $q->where('status', '!=', 'dibatalkan')
                    ->whereHas('payment', fn ($pq) => $pq->where('status', 'berhasil'));
            })
            ->groupBy('product_id', 'product_name', 'club_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalCustomers',
            'totalOrders',
            'totalRevenue',
            'waitingPaymentCount',
            'waitingVerificationCount',
            'chartLabels',
            'chartRevenues',
            'chartOrders',
            'recentOrders',
            'bestSellingProducts'
        ));
    }
}
