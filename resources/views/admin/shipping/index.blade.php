@extends('layouts.admin')

@section('title', 'Pengiriman & Resi — RD Football Store')
@section('page-title', 'Manajemen Pengiriman & Resi')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.shipping.index') }}" class="flex flex-wrap items-center gap-2.5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau no. resi..."
            class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
        <select name="status" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
            <option value="">Semua Status Kirim</option>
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
                        <th class="px-5 py-3.5">Pesanan &amp; Tujuan</th>
                        <th class="px-5 py-3.5">Ekspedisi</th>
                        <th class="px-5 py-3.5">Layanan</th>
                        <th class="px-5 py-3.5">Nomor Resi</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($shippings as $ship)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.orders.show', $ship->order) }}" class="font-bold text-zinc-900 hover:text-amber-600">
                                    {{ $ship->order->order_number }}
                                </a>
                                <p class="text-xs text-zinc-500">{{ $ship->order->recipient_name }} · {{ $ship->order->shipping_city }}</p>
                                <p class="text-[11px] text-zinc-400">Bayar: {{ $ship->order->payment?->status_label }}</p>
                            </td>
                            <td class="px-3 py-3.5">
                                <input type="text" form="shipping-form-{{ $ship->id }}" name="courier" value="{{ $ship->courier }}" required class="w-24 px-2.5 py-1.5 rounded-lg border border-zinc-300 text-xs font-semibold">
                            </td>
                            <td class="px-3 py-3.5">
                                <input type="text" form="shipping-form-{{ $ship->id }}" name="service_type" value="{{ $ship->service_type }}" required class="w-20 px-2.5 py-1.5 rounded-lg border border-zinc-300 text-xs">
                            </td>
                            <td class="px-3 py-3.5">
                                <input type="text" form="shipping-form-{{ $ship->id }}" name="tracking_number" value="{{ $ship->tracking_number }}" placeholder="Input resi" class="w-40 px-2.5 py-1.5 rounded-lg border border-zinc-300 text-xs">
                            </td>
                            <td class="px-3 py-3.5">
                                <select form="shipping-form-{{ $ship->id }}" name="status" class="px-2.5 py-1.5 rounded-lg border border-zinc-300 text-xs font-semibold">
                                    <option value="dikemas" @selected($ship->status === 'dikemas' || $ship->status === 'belum_dikirim')>Dikemas</option>
                                    <option value="dikirim" @selected($ship->status === 'dikirim')>Dikirim</option>
                                    <option value="selesai" @selected($ship->status === 'selesai')>Selesai</option>
                                </select>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form id="shipping-form-{{ $ship->id }}" method="POST" action="{{ route('admin.shipping.update', $ship) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-xs font-semibold transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-500">Belum ada data pengiriman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $shippings->links() }}
        </div>
    </div>
</div>
@endsection
