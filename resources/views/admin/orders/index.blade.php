@extends('layouts.admin')

@section('title', 'Data Pesanan — RD Football Store')
@section('page-title', 'Manajemen Pesanan')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2.5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. invoice atau nama pelanggan..."
            class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
        <select name="status" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
            <option value="">Semua Status</option>
            @foreach ($statuses as $val => $label)
                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl">Filter</button>
    </form>

    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3.5">No. Pesanan</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Item</th>
                        <th class="px-5 py-3.5">Total</th>
                        <th class="px-5 py-3.5">Pembayaran</th>
                        <th class="px-5 py-3.5">Status Pesanan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-zinc-900">{{ $order->order_number }}</p>
                                <p class="text-xs text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-zinc-800">{{ $order->user->name ?? $order->recipient_name }}</p>
                                <p class="text-xs text-zinc-500">{{ $order->shipping_city }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-zinc-700">{{ $order->items->sum('quantity') }} pcs</td>
                            <td class="px-5 py-3.5 font-bold text-zinc-900">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <p class="text-xs text-zinc-500 mb-1">{{ $order->payment?->method_label }}</p>
                                <x-status-badge :status="$order->payment?->status ?? 'menunggu_pembayaran'" />
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="px-3.5 py-1.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-xs font-semibold transition">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-zinc-500">Belum ada pesanan yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
