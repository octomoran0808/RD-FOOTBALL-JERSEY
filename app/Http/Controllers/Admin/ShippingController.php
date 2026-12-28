<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ShippingUpdateRequest;
use App\Models\Shipping;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ShippingController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }

    public function index(Request $request): View
    {
        $query = Shipping::with(['order.user', 'order.payment'])
            ->whereHas('order', fn ($q) => $q->where('status', '!=', 'dibatalkan'));

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('tracking_number', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$search}%"));
            });
        }

        $shippings = $query->latest()->paginate(12)->withQueryString();
        $statuses = Shipping::STATUS_LABELS;

        return view('admin.shipping.index', compact('shippings', 'statuses'));
    }

    public function update(ShippingUpdateRequest $request, Shipping $shipping): RedirectResponse
    {
        try {
            $this->orderService->updateStatusAndShipping($shipping->order, $request->validated());

            return back()->with('success', 'Informasi pengiriman dan nomor resi berhasil diperbarui.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
