<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $query = $request->user()->orders()->with(['items', 'payment', 'shipping']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->string('search')->trim() . '%');
        }

        $orders = $query->latest()->paginate(8)->withQueryString();
        $statuses = Order::STATUS_LABELS;

        return view('user.orders.index', compact('orders', 'statuses'));
    }

    public function show(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load(['items.product', 'payment', 'shipping']);

        return view('user.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        try {
            $this->orderService->cancelByUser($order);

            return back()->with('success', 'Pesanan berhasil dibatalkan dan stok telah dikembalikan.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        try {
            $this->orderService->confirmReceivedByUser($order);

            return back()->with('success', 'Terima kasih! Pesanan telah dikonfirmasi selesai.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
