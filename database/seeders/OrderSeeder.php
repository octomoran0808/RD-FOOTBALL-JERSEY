<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $admin = User::where('role', 'admin')->first();
        $budi = User::where('email', 'budi@example.com')->first();
        $siti = User::where('email', 'siti@example.com')->first();
        $andi = User::where('email', 'andi@example.com')->first();

        $rm = Product::with(['club', 'category', 'sizes'])->where('sku', 'FJS-RM-2526-H')->first();
        $mu = Product::with(['club', 'category', 'sizes'])->where('sku', 'FJS-MU-2526-H')->first();
        $idn = Product::with(['club', 'category', 'sizes'])->where('sku', 'FJS-IDN-2526-H')->first();
        $arg = Product::with(['club', 'category', 'sizes'])->where('sku', 'FJS-ARG-2425-H')->first();

        if (! $admin || ! $budi || ! $siti || ! $andi || ! $rm || ! $mu || ! $idn || ! $arg) {
            return;
        }

        // Order 1: Completed order (Budi) - counted in revenue
        $this->createSampleOrder(
            user: $budi,
            orderNumber: 'FJS-' . now()->subDays(5)->format('Ymd') . '-0001',
            items: [
                ['product' => $rm, 'size' => 'L', 'qty' => 1, 'custom_name' => 'BELLINGHAM', 'custom_number' => '5'],
                ['product' => $idn, 'size' => 'M', 'qty' => 1, 'custom_name' => null, 'custom_number' => null],
            ],
            shippingCost: 18000,
            courier: 'JNE',
            service: 'REG',
            trackingNumber: 'JNE0098123456',
            orderStatus: 'selesai',
            paymentMethod: 'bca',
            paymentStatus: 'berhasil',
            shippingStatus: 'selesai',
            verifierId: $admin->id,
            daysAgo: 5
        );

        // Order 2: Shipped order (Siti) - counted in revenue
        $this->createSampleOrder(
            user: $siti,
            orderNumber: 'FJS-' . now()->subDays(2)->format('Ymd') . '-0002',
            items: [
                ['product' => $arg, 'size' => 'M', 'qty' => 2, 'custom_name' => 'MESSI', 'custom_number' => '10'],
            ],
            shippingCost: 20000,
            courier: 'J&T',
            service: 'EZ',
            trackingNumber: 'JT8812004512',
            orderStatus: 'dikirim',
            paymentMethod: 'mandiri',
            paymentStatus: 'berhasil',
            shippingStatus: 'dikirim',
            verifierId: $admin->id,
            daysAgo: 2
        );

        // Order 3: Waiting verification (Andi)
        $this->createSampleOrder(
            user: $andi,
            orderNumber: 'FJS-' . now()->subDay()->format('Ymd') . '-0003',
            items: [
                ['product' => $mu, 'size' => 'L', 'qty' => 1, 'custom_name' => null, 'custom_number' => null],
            ],
            shippingCost: 17000,
            courier: 'SiCepat',
            service: 'REG',
            trackingNumber: null,
            orderStatus: 'menunggu_verifikasi',
            paymentMethod: 'bri',
            paymentStatus: 'menunggu_verifikasi',
            shippingStatus: 'belum_dikirim',
            verifierId: null,
            daysAgo: 1
        );

        // Order 4: Waiting payment (Budi)
        $this->createSampleOrder(
            user: $budi,
            orderNumber: 'FJS-' . now()->format('Ymd') . '-0004',
            items: [
                ['product' => $idn, 'size' => 'L', 'qty' => 1, 'custom_name' => 'JAY', 'custom_number' => '3'],
            ],
            shippingCost: 32000,
            courier: 'JNE',
            service: 'YES',
            trackingNumber: null,
            orderStatus: 'menunggu_pembayaran',
            paymentMethod: 'bni',
            paymentStatus: 'menunggu_pembayaran',
            shippingStatus: 'belum_dikirim',
            verifierId: null,
            daysAgo: 0
        );
    }

    private function createSampleOrder(
        User $user,
        string $orderNumber,
        array $items,
        float $shippingCost,
        string $courier,
        string $service,
        ?string $trackingNumber,
        string $orderStatus,
        string $paymentMethod,
        string $paymentStatus,
        string $shippingStatus,
        ?int $verifierId,
        int $daysAgo
    ): void {
        $address = $user->addresses()->first();
        $createdAt = now()->subDays($daysAgo);

        $subtotal = 0;
        foreach ($items as $entry) {
            $subtotal += $entry['product']->effective_price * $entry['qty'];
        }

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => $user->id,
            'address_id' => $address?->id,
            'recipient_name' => $address?->recipient_name ?? $user->name,
            'recipient_phone' => $address?->recipient_phone ?? ($user->phone ?? '081200000000'),
            'shipping_address' => $address?->address_line ?? 'Jl. Contoh Alamat No. 1',
            'shipping_city' => $address?->city ?? 'Jakarta',
            'shipping_province' => $address?->province ?? 'DKI Jakarta',
            'shipping_postal_code' => $address?->postal_code ?? '10110',
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total_amount' => $subtotal + $shippingCost,
            'status' => $orderStatus,
            'stock_deducted' => true,
            'expires_at' => $createdAt->copy()->addHours(24),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        foreach ($items as $entry) {
            $product = $entry['product'];
            $sizeRow = $product->sizes->firstWhere('size', $entry['size']);
            $unitPrice = $product->effective_price;

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_size_id' => $sizeRow->id,
                'product_name' => $product->name,
                'club_name' => $product->club->name,
                'category_name' => $product->category->name,
                'season' => $product->season,
                'jersey_type' => $product->jersey_type,
                'version' => $product->version,
                'size' => $entry['size'],
                'custom_name' => $entry['custom_name'],
                'custom_number' => $entry['custom_number'],
                'unit_price' => $unitPrice,
                'quantity' => $entry['qty'],
                'subtotal' => $unitPrice * $entry['qty'],
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        Payment::create([
            'order_id' => $order->id,
            'payment_method' => $paymentMethod,
            'sender_name' => $paymentStatus !== 'menunggu_pembayaran' ? $user->name : null,
            'sender_account' => $paymentStatus !== 'menunggu_pembayaran' ? '****-4410' : null,
            'amount' => $order->total_amount,
            'proof_image' => null,
            'status' => $paymentStatus,
            'verified_by' => $verifierId,
            'uploaded_at' => $paymentStatus !== 'menunggu_pembayaran' ? $createdAt->copy()->addMinutes(30) : null,
            'verified_at' => $paymentStatus === 'berhasil' ? $createdAt->copy()->addHours(2) : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        Shipping::create([
            'order_id' => $order->id,
            'courier' => $courier,
            'service_type' => $service,
            'tracking_number' => $trackingNumber,
            'shipping_cost' => $shippingCost,
            'status' => $shippingStatus,
            'shipped_at' => in_array($shippingStatus, ['dikirim', 'selesai']) ? $createdAt->copy()->addDay() : null,
            'delivered_at' => $shippingStatus === 'selesai' ? $createdAt->copy()->addDays(3) : null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);
    }
}
