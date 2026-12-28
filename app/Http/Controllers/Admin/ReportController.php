<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$period, $startDate, $endDate] = $this->resolvePeriod($request);

        $baseOrders = $this->validOrdersQuery($startDate, $endDate);

        $totalTransactions = (clone $baseOrders)->count();
        $totalRevenue = (float) (clone $baseOrders)->sum('total_amount');

        $orderIds = (clone $baseOrders)->pluck('id');

        $totalProductsSold = (int) OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        $bestSellingProducts = OrderItem::select(
            'product_name',
            'club_name',
            'category_name',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->whereIn('order_id', $orderIds)
            ->groupBy('product_name', 'club_name', 'category_name')
            ->orderByDesc('total_qty')
            ->take(8)
            ->get();

        $categorySummary = OrderItem::select(
            'category_name',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_sales')
        )
            ->whereIn('order_id', $orderIds)
            ->groupBy('category_name')
            ->orderByDesc('total_sales')
            ->get();

        $transactions = (clone $baseOrders)
            ->with(['user', 'payment', 'items'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.index', compact(
            'period',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalProductsSold',
            'totalRevenue',
            'bestSellingProducts',
            'categorySummary',
            'transactions'
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        [$period, $startDate, $endDate] = $this->resolvePeriod($request);

        $orders = $this->validOrdersQuery($startDate, $endDate)
            ->with(['user', 'payment', 'items'])
            ->latest()
            ->get();

        $filename = 'laporan-penjualan-' . $startDate->format('Ymd') . '-' . $endDate->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($orders) {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Microsoft Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['No. Pesanan', 'Tanggal', 'Pelanggan', 'Email', 'Jumlah Item', 'Subtotal', 'Ongkir', 'Total', 'Metode Bayar', 'Status Pesanan']);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i'),
                    $order->user->name ?? $order->recipient_name,
                    $order->user->email ?? '-',
                    $order->items->sum('quantity'),
                    $order->subtotal,
                    $order->shipping_cost,
                    $order->total_amount,
                    $order->payment?->method_label ?? '-',
                    $order->status_label,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function resolvePeriod(Request $request): array
    {
        $period = $request->string('period', 'monthly')->toString();

        switch ($period) {
            case 'daily':
                $startDate = Carbon::today();
                $endDate = Carbon::today();
                break;
            case 'weekly':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'yearly':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                break;
            case 'custom':
                $startDate = $request->filled('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfMonth();
                $endDate = $request->filled('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::today();
                break;
            default:
                $period = 'monthly';
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
        }

        return [$period, $startDate->startOfDay(), $endDate->endOfDay()];
    }

    private function validOrdersQuery(Carbon $startDate, Carbon $endDate)
    {
        return Order::where('status', '!=', 'dibatalkan')
            ->whereHas('payment', fn ($q) => $q->where('status', 'berhasil'))
            ->whereBetween('created_at', [$startDate, $endDate]);
    }
}
