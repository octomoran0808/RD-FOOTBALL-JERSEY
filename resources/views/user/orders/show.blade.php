@extends('layouts.app')

@section('title', 'Detail Transaksi ' . $order->order_number . ' — RD Football Store')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-zinc-500 hover:text-zinc-950">&larr; Kembali ke Riwayat Pesanan</a>
            <h1 class="text-2xl font-extrabold text-zinc-950 mt-1">Detail Pesanan {{ $order->order_number }}</h1>
            <p class="text-xs text-zinc-500">Tanggal transaksi: {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div class="flex items-center gap-2">
            <x-status-badge :status="$order->payment?->status ?? 'menunggu_pembayaran'" />
            <x-status-badge :status="$order->status" />
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Items -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 overflow-hidden">
                <div class="px-6 py-4 border-b border-zinc-300">
                    <h2 class="text-base font-bold text-zinc-950">Daftar Produk Dibeli</h2>
                </div>
                <div class="divide-y divide-zinc-100">
                    @foreach ($order->items as $item)
                        <div class="p-5 flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold text-amber-600 uppercase">{{ $item->club_name }} · {{ $item->season }}</p>
                                <p class="font-bold text-zinc-950">{{ $item->product_name }}</p>
                                <p class="text-xs text-zinc-500 mt-0.5">
                                    Ukuran: <strong class="text-zinc-800">{{ $item->size }}</strong> ·
                                    {{ $item->version === 'player_version' ? 'Player Version' : 'Fan Version' }}
                                    @if ($item->custom_name || $item->custom_number)
                                        · Custom: <strong class="text-zinc-800">{{ $item->custom_name }} #{{ $item->custom_number }}</strong>
                                    @endif
                                </p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-xs text-zinc-500">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                <p class="font-extrabold text-zinc-950">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="bg-zinc-100 px-6 py-4 border-t border-zinc-300 space-y-1.5 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-zinc-600">
                        <span>Ongkos Kirim</span>
                        <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-zinc-950 pt-2 border-t border-zinc-300">
                        <span>Total Pembayaran</span>
                        <span class="text-amber-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Shipping & Tracking -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-zinc-950">Informasi Pengiriman</h2>
                    <x-status-badge :status="$order->shipping?->status ?? 'belum_dikirim'" />
                </div>
                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs text-zinc-500">Penerima</p>
                        <p class="font-semibold text-zinc-900">{{ $order->recipient_name }} ({{ $order->recipient_phone }})</p>
                        <p class="text-xs text-zinc-600 mt-1">{{ $order->shipping_address }}, {{ $order->shipping_city }}, {{ $order->shipping_province }} {{ $order->shipping_postal_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-zinc-500">Kurir &amp; Nomor Resi</p>
                        <p class="font-semibold text-zinc-900">{{ $order->shipping?->courier }} {{ $order->shipping?->service_type }}</p>
                        <p class="text-sm font-extrabold text-amber-600 mt-1">
                            {{ $order->shipping?->tracking_number ?: 'Resi belum tersedia' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment & User Actions -->
        <div class="space-y-6">
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-base font-bold text-zinc-950">Status Pembayaran</h2>
                <div class="text-sm space-y-1.5">
                    <p><span class="text-zinc-500">Metode:</span> <strong class="text-zinc-900">{{ $order->payment?->method_label }}</strong></p>
                    <p><span class="text-zinc-500">Status:</span> <strong class="text-zinc-900">{{ $order->payment?->status_label }}</strong></p>
                    @if ($order->payment?->rejection_reason)
                        <p class="text-xs text-amber-600 bg-amber-100 p-2.5 rounded-xl border border-amber-300 mt-2">Alasan ditolak: {{ $order->payment->rejection_reason }}</p>
                    @endif
                </div>

                @if ($order->payment?->proof_image)
                    <a href="{{ route('orders.payment.proof', $order) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-600 hover:underline">
                        <i data-lucide="image" class="w-3.5 h-3.5"></i>
                        <span>Lihat Bukti Pembayaran</span>
                    </a>
                @endif

                <div class="pt-3 border-t border-zinc-100 space-y-2">
                    @if ($order->payment && $order->payment->status !== 'berhasil' && $order->status !== 'dibatalkan')
                        <a href="{{ route('orders.payment', $order) }}" class="block w-full text-center py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                            {{ $order->payment->proof_image ? 'Unggah Ulang Bukti Bayar' : 'Bayar & Unggah Bukti' }}
                        </a>
                    @endif

                    @if ($order->status === 'dikirim')
                        <form method="POST" action="{{ route('orders.confirm-received', $order) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                Konfirmasi Pesanan Diterima
                            </button>
                        </form>
                    @endif

                    @if (in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']) && $order->payment?->status !== 'berhasil')
                        <button type="button"
                            data-confirm-action="{{ route('orders.cancel', $order) }}"
                            data-confirm-method="PATCH"
                            data-confirm-message="Batalkan pesanan {{ $order->order_number }}?"
                            class="w-full py-2.5 rounded-xl bg-zinc-100 hover:bg-amber-100 text-zinc-700 hover:text-amber-600 text-xs font-bold transition">
                            Batalkan Pesanan
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
