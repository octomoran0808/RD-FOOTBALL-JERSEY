<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\ProductSize;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutService
{
    public function checkout(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = $user->cart()->with(['items.product.club', 'items.product.category', 'items.productSize'])->first();

            if (! $cart || $cart->items->isEmpty()) {
                throw new RuntimeException('Keranjang belanja Anda masih kosong.');
            }

            $courierOption = Shipping::COURIERS[$data['shipping_method']] ?? null;
            if (! $courierOption) {
                throw new RuntimeException('Metode pengiriman tidak valid.');
            }

            $addressData = $this->resolveShippingAddress($user, $data);

            // Lock all product sizes involved to prevent race-condition overselling
            $sizeIds = $cart->items->pluck('product_size_id')->unique()->values();
            $lockedSizes = ProductSize::whereIn('id', $sizeIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Group total requested quantity per size ID
            $requestedBySize = [];
            foreach ($cart->items as $item) {
                $requestedBySize[$item->product_size_id] = ($requestedBySize[$item->product_size_id] ?? 0) + $item->quantity;
            }

            foreach ($requestedBySize as $sizeId => $totalQty) {
                $lockedSize = $lockedSizes->get($sizeId);
                if (! $lockedSize || $lockedSize->stock < $totalQty) {
                    $sizeLabel = $lockedSize ? $lockedSize->size : '-';
                    $available = $lockedSize ? $lockedSize->stock : 0;
                    throw new RuntimeException("Stok ukuran {$sizeLabel} tidak mencukupi (tersisa {$available} pcs).");
                }
            }

            $subtotal = 0;
            $preparedItems = [];

            foreach ($cart->items as $item) {
                $product = $item->product()->with(['club', 'category'])->lockForUpdate()->first();
                if (! $product || $product->status !== 'active') {
                    throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                }

                $unitPrice = $product->effective_price;
                $lineSubtotal = $unitPrice * $item->quantity;
                $subtotal += $lineSubtotal;

                $lockedSize = $lockedSizes->get($item->product_size_id);

                $preparedItems[] = [
                    'product_id' => $product->id,
                    'product_size_id' => $lockedSize->id,
                    'product_name' => $product->name,
                    'club_name' => $product->club->name ?? '-',
                    'category_name' => $product->category->name ?? '-',
                    'season' => $product->season,
                    'jersey_type' => $product->jersey_type,
                    'version' => $product->version,
                    'size' => $lockedSize->size,
                    'custom_name' => $item->custom_name,
                    'custom_number' => $item->custom_number,
                    'unit_price' => $unitPrice,
                    'quantity' => $item->quantity,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingCost = (float) $courierOption['cost'];
            $totalAmount = $subtotal + $shippingCost;

            $order = Order::create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'address_id' => $addressData['address_id'],
                'recipient_name' => $addressData['recipient_name'],
                'recipient_phone' => $addressData['recipient_phone'],
                'shipping_address' => $addressData['shipping_address'],
                'shipping_city' => $addressData['shipping_city'],
                'shipping_province' => $addressData['shipping_province'],
                'shipping_postal_code' => $addressData['shipping_postal_code'],
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total_amount' => $totalAmount,
                'status' => 'menunggu_pembayaran',
                'stock_deducted' => true,
                'expires_at' => now()->addHours(24),
            ]);

            foreach ($preparedItems as $itemData) {
                $order->items()->create($itemData);
                $lockedSizes->get($itemData['product_size_id'])->decrement('stock', $itemData['quantity']);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $data['payment_method'],
                'amount' => $totalAmount,
                'status' => 'menunggu_pembayaran',
            ]);

            Shipping::create([
                'order_id' => $order->id,
                'courier' => $courierOption['courier'],
                'service_type' => $courierOption['service'],
                'shipping_cost' => $shippingCost,
                'status' => 'belum_dikirim',
            ]);

            $cart->items()->delete();

            return $order->load(['items', 'payment', 'shipping']);
        });
    }

    private function resolveShippingAddress(User $user, array $data): array
    {
        if (! empty($data['address_id'])) {
            $address = Address::where('id', $data['address_id'])
                ->where('user_id', $user->id)
                ->first();

            if (! $address) {
                throw new RuntimeException('Alamat pengiriman tidak valid.');
            }

            return [
                'address_id' => $address->id,
                'recipient_name' => $address->recipient_name,
                'recipient_phone' => $address->recipient_phone,
                'shipping_address' => $address->address_line,
                'shipping_city' => $address->city,
                'shipping_province' => $address->province,
                'shipping_postal_code' => $address->postal_code,
            ];
        }

        if (! empty($data['save_address'])) {
            $saved = Address::create([
                'user_id' => $user->id,
                'label' => $data['address_label'] ?? 'Alamat Baru',
                'recipient_name' => $data['recipient_name'],
                'recipient_phone' => $data['recipient_phone'],
                'address_line' => $data['shipping_address'],
                'city' => $data['shipping_city'],
                'province' => $data['shipping_province'],
                'postal_code' => $data['shipping_postal_code'],
                'is_default' => $user->addresses()->count() === 0,
            ]);
            $addressId = $saved->id;
        } else {
            $addressId = null;
        }

        return [
            'address_id' => $addressId,
            'recipient_name' => $data['recipient_name'],
            'recipient_phone' => $data['recipient_phone'],
            'shipping_address' => $data['shipping_address'],
            'shipping_city' => $data['shipping_city'],
            'shipping_province' => $data['shipping_province'],
            'shipping_postal_code' => $data['shipping_postal_code'],
        ];
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'FJS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
