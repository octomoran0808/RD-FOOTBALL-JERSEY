<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductSize;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderService
{
    public function updateStatusAndShipping(Order $order, array $data): void
    {
        DB::transaction(function () use ($order, $data) {
            $order = Order::with(['items', 'payment', 'shipping'])->lockForUpdate()->findOrFail($order->id);
            $newStatus = $data['status'];

            if ($newStatus === 'dibatalkan') {
                $this->restoreStockIfNeeded($order);
                $order->update(['status' => 'dibatalkan']);

                if ($order->payment && in_array($order->payment->status, ['menunggu_pembayaran', 'menunggu_verifikasi'])) {
                    $order->payment->update(['status' => 'kedaluwarsa']);
                }

                return;
            }

            if (in_array($newStatus, ['diproses', 'dikemas', 'dikirim', 'selesai']) && $order->payment?->status !== 'berhasil') {
                throw new RuntimeException('Pesanan hanya dapat diproses/dikirim setelah pembayaran diverifikasi berhasil.');
            }

            if ($newStatus === 'dikirim' && empty($data['tracking_number']) && empty($order->shipping?->tracking_number)) {
                throw new RuntimeException('Nomor resi wajib diisi saat status pesanan diubah menjadi Dikirim.');
            }

            $order->update(['status' => $newStatus]);

            if ($order->shipping) {
                $shippingStatus = match ($newStatus) {
                    'dikemas' => 'dikemas',
                    'dikirim' => 'dikirim',
                    'selesai' => 'selesai',
                    default => $order->shipping->status,
                };

                $order->shipping->update([
                    'courier' => $data['courier'] ?? $order->shipping->courier,
                    'service_type' => $data['service_type'] ?? $order->shipping->service_type,
                    'tracking_number' => $data['tracking_number'] ?? $order->shipping->tracking_number,
                    'status' => $shippingStatus,
                    'shipped_at' => $newStatus === 'dikirim' && ! $order->shipping->shipped_at ? now() : $order->shipping->shipped_at,
                    'delivered_at' => $newStatus === 'selesai' && ! $order->shipping->delivered_at ? now() : $order->shipping->delivered_at,
                ]);
            }
        });
    }

    public function cancelByUser(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::with(['items', 'payment'])->lockForUpdate()->findOrFail($order->id);

            if (! in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']) || $order->payment?->status === 'berhasil') {
                throw new RuntimeException('Pesanan yang sudah dibayar atau sedang diproses tidak dapat dibatalkan.');
            }

            $this->restoreStockIfNeeded($order);

            $order->update(['status' => 'dibatalkan']);

            if ($order->payment && $order->payment->status !== 'berhasil') {
                $order->payment->update(['status' => 'kedaluwarsa']);
            }
        });
    }

    public function confirmReceivedByUser(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $order = Order::with('shipping')->lockForUpdate()->findOrFail($order->id);

            if ($order->status !== 'dikirim') {
                throw new RuntimeException('Hanya pesanan berstatus Dikirim yang dapat dikonfirmasi selesai.');
            }

            $order->update(['status' => 'selesai']);
            if ($order->shipping) {
                $order->shipping->update([
                    'status' => 'selesai',
                    'delivered_at' => now(),
                ]);
            }
        });
    }

    private function restoreStockIfNeeded(Order $order): void
    {
        if (! $order->stock_deducted) {
            return;
        }

        foreach ($order->items as $item) {
            $size = ProductSize::where('id', $item->product_size_id)->lockForUpdate()->first();
            if ($size) {
                $size->increment('stock', $item->quantity);
            }
        }

        $order->update(['stock_deducted' => false]);
    }
}
