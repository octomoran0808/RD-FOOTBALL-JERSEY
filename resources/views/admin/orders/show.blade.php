@extends('layouts.admin')

@section('title', 'Detail Pesanan — RD Football Store')
@section('page-title', 'Detail Pesanan ' . $order->order_number)

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-zinc-200 rounded-2xl border border-zinc-300 p-5">
        <div>
            <div class="flex items-center gap-3">
                <h2 class="text-xl font-extrabold text-zinc-950">{{ $order->order_number }}</h2>
                <x-status-badge :status="$order->status" />
            </div>
            <p class="text-xs text-zinc-500 mt-1">Dipesan pada {{ $order->created_at->format('d M Y, H:i') }} oleh {{ $order->user->name }} ({{ $order->user->email }})</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-sm font-semibold text-zinc-700">&larr; Kembali ke Daftar</a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Items & Address -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 overflow-hidden">
                <div class="px-6 py-4 border-b border-zinc-300">
                    <h3 class="text-base font-bold text-zinc-950">Daftar Produk Pesanan (Snapshot)</h3>
                </div>
                <div class="divide-y divide-zinc-100">
                    @foreach ($order->items as $item)
                        <div class="p-5 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold text-amber-600 uppercase">{{ $item->club_name }} · {{ $item->season }}</p>
                                <p class="font-bold text-zinc-900">{{ $item->product_name }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5">
                                    Ukuran: <span class="font-semibold text-zinc-800">{{ $item->size }}</span> ·
                                    Versi: {{ $item->version === 'player_version' ? 'Player Version' : 'Fan Version' }}
                                    @if ($item->custom_name || $item->custom_number)
                                        · Custom: <span class="font-bold text-zinc-800">{{ $item->custom_name }} #{{ $item->custom_number }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-xs text-zinc-500">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                <p class="font-bold text-zinc-950">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="bg-zinc-100 px-6 py-4 border-t border-zinc-300 space-y-1.5 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal Produk</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Ongkos Kirim ({{ $order->shipping?->courier }} {{ $order->shipping?->service_type }})</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-zinc-950 pt-2 border-t border-zinc-300">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
                <h3 class="text-base font-bold text-zinc-950 mb-3">Alamat Pengiriman</h3>
                <p class="font-semibold text-zinc-900">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                <p class="text-sm text-zinc-600 mt-1">{{ $order->shipping_address }}</p>
                <p class="text-sm text-zinc-600">{{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</p>
                @if ($order->notes)
                    <p class="mt-3 text-xs bg-zinc-100 p-3 rounded-xl border border-zinc-300 text-zinc-600">Catatan: {{ $order->notes }}</p>
                @endif
            </div>
        </div>

        <!-- Payment Verification & Order Status Form -->
        <div class="space-y-6">
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-zinc-950">Informasi Pembayaran</h3>
                    <x-status-badge :status="$order->payment?->status ?? 'menunggu_pembayaran'" />
                </div>
                <div class="text-sm space-y-1.5 text-zinc-700">
                    <p><span class="text-zinc-500">Metode:</span> <span class="font-semibold">{{ $order->payment?->method_label }}</span></p>
                    <p><span class="text-zinc-500">Pengirim:</span> {{ $order->payment?->sender_name ?? '-' }} ({{ $order->payment?->sender_account ?? '-' }})</p>
                    <p><span class="text-zinc-500">Nominal:</span> <span class="font-bold">Rp {{ number_format($order->payment?->amount ?? $order->total_amount, 0, ',', '.') }}</span></p>
                </div>

                @if ($order->payment?->proof_image)
                    <div class="pt-2">
                        <p class="text-xs font-semibold text-zinc-500 mb-2">Bukti Transfer Pelanggan:</p>
                        <a href="{{ route('admin.payments.proof', $order->payment) }}" target="_blank" class="block rounded-xl overflow-hidden border border-zinc-300">
                            <img src="{{ route('admin.payments.proof', $order->payment) }}" alt="Bukti Transfer" class="w-full max-h-56 object-contain bg-zinc-900">
                        </a>
                    </div>
                @endif

                @if ($order->payment && $order->payment->status !== 'berhasil' && $order->status !== 'dibatalkan')
                    <div class="pt-3 border-t border-zinc-300 space-y-2">
                        <form method="POST" action="{{ route('admin.payments.verify', $order->payment) }}">
                            @csrf
                            <input type="hidden" name="decision" value="approve">
                            <button type="submit" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition">
                                Setujui Pembayaran
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.verify', $order->payment) }}" class="space-y-2">
                            @csrf
                            <input type="hidden" name="decision" value="reject">
                            <input type="text" name="rejection_reason" required placeholder="Alasan penolakan..." class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-xs">
                            <button type="submit" class="w-full py-2 bg-amber-100 hover:bg-amber-200 text-amber-600 text-xs font-bold rounded-xl transition">
                                Tolak Pembayaran
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
                <h3 class="text-base font-bold text-zinc-950 mb-4">Perbarui Status &amp; Pengiriman</h3>
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}" class="space-y-3.5">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1">Status Pesanan</label>
                        <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-zinc-300 text-sm">
                            @foreach ($statuses as $val => $label)
                                <option value="{{ $val }}" @selected($order->status === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1">Ekspedisi</label>
                            <input type="text" name="courier" value="{{ $order->shipping?->courier }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-700 mb-1">Layanan</label>
                            <input type="text" name="service_type" value="{{ $order->shipping?->service_type }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-700 mb-1">Nomor Resi</label>
                        <input type="text" name="tracking_number" value="{{ $order->shipping?->tracking_number }}" placeholder="Masukkan resi pengiriman"
                            class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                    </div>
                    <button type="submit" class="w-full py-2.5 bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold rounded-xl transition">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
