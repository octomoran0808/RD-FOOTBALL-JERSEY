@extends('layouts.app')

@section('title', 'Riwayat Pesanan — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Riwayat Pesanan Saya</h1>
            <p class="text-sm text-zinc-500 mt-1">Pantau status pembayaran dan pengiriman seluruh transaksi Anda.</p>
        </div>
        <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. invoice..."
                class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
                <option value="">Semua Status</option>
                @foreach ($statuses as $val => $lbl)
                    <option value="{{ $val }}" @selected(request('status') === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 text-white text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($orders as $order)
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 sm:p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-zinc-100">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-extrabold text-zinc-950">{{ $order->order_number }}</span>
                        <span class="text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs text-zinc-500">Bayar:</span>
                        <x-status-badge :status="$order->payment?->status ?? 'menunggu_pembayaran'" />
                        <span class="text-xs text-zinc-500 ml-2">Pesanan:</span>
                        <x-status-badge :status="$order->status" />
                    </div>
                </div>

                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        @foreach ($order->items->take(2) as $item)
                            <p class="text-sm font-semibold text-zinc-800">
                                {{ $item->product_name }} <span class="text-zinc-500 font-normal">({{ $item->size }} · {{ $item->quantity }}x)</span>
                            </p>
                        @endforeach
                        @if ($order->items->count() > 2)
                            <p class="text-xs text-zinc-500">+ {{ $order->items->count() - 2 }} item lainnya</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-3 sm:text-right">
                        <div>
                            <p class="text-xs text-zinc-500">Total Pembayaran</p>
                            <p class="text-lg font-extrabold text-zinc-950">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                        @if (in_array($order->payment?->status, ['menunggu_pembayaran', 'ditolak']) && $order->status !== 'dibatalkan')
                            <a href="{{ route('orders.payment', $order) }}" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                                Bayar Sekarang
                            </a>
                        @endif
                        <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-zinc-800 text-white text-xs font-bold transition">
                            Detail Transaksi
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-zinc-200 rounded-3xl border border-zinc-300 p-12 text-center">
                <i data-lucide="package-open" class="w-14 h-14 text-zinc-300 mx-auto mb-3"></i>
                <h2 class="text-lg font-bold text-zinc-900">Belum ada riwayat transaksi</h2>
                <p class="text-sm text-zinc-500 mt-1">Yuk temukan jersey impian Anda di katalog kami.</p>
                <a href="{{ route('catalog.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-red-600 text-white text-sm font-bold">Lihat Katalog</a>
            </div>
        @endforelse
    </div>

    <div>
        {{ $orders->links() }}
    </div>
</div>
@endsection
