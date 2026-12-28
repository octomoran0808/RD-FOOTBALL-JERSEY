<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderStatusRequest;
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
        $query = Order::with(['user', 'payment', 'shipping', 'items']);

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $orders = $query->latest()->paginate(12)->withQueryString();
        $statuses = Order::STATUS_LABELS;

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items', 'payment.verifier', 'shipping']);
        $statuses = Order::STATUS_LABELS;

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function updateStatus(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        try {
            $this->orderService->updateStatusAndShipping($order, $request->validated());

            return back()->with('success', 'Status pesanan dan informasi pengiriman berhasil diperbarui.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
