@extends('layouts.admin')

@section('title', 'Detail Pengguna — RD Football Store')
@section('page-title', 'Detail Pengguna')

@section('content')
<div class="space-y-6">
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full {{ $user->isAdmin() ? 'bg-red-600 text-white' : 'bg-zinc-900 text-white' }} flex items-center justify-center text-lg font-extrabold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-extrabold text-zinc-950">{{ $user->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $user->isAdmin() ? 'bg-zinc-950 text-white' : 'bg-zinc-100 text-zinc-700' }}">
                        {{ $user->isAdmin() ? 'Admin' : 'User' }}
                    </span>
                </div>
                <p class="text-sm text-zinc-500">{{ $user->email }} · {{ $user->phone ?? 'Tanpa nomor telepon' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2.5">
            <x-status-badge :status="$user->is_active ? 'active' : 'inactive'" />
            <a href="{{ route('admin.users.edit', $user) }}" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold transition">Edit</a>
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-xl bg-zinc-100 text-zinc-700 text-sm font-semibold">Kembali</a>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
            <h3 class="text-base font-bold text-zinc-950 mb-4">Alamat Pengiriman Tersimpan</h3>
            <div class="space-y-3">
                @forelse ($user->addresses as $addr)
                    <div class="p-3.5 rounded-xl bg-zinc-100 border border-zinc-300 text-sm">
                        <div class="flex items-center justify-between mb-1">
                            <span class="font-bold text-zinc-900">{{ $addr->label }}</span>
                            @if ($addr->is_default)
                                <span class="text-[11px] px-2 py-0.5 rounded-full bg-amber-200 text-amber-700 font-semibold">Utama</span>
                            @endif
                        </div>
                        <p class="font-medium text-zinc-800">{{ $addr->recipient_name }} ({{ $addr->recipient_phone }})</p>
                        <p class="text-xs text-zinc-600 mt-1">{{ $addr->full_address }}</p>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500">Tidak ada alamat tersimpan.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-2 bg-zinc-200 rounded-2xl border border-zinc-300 overflow-hidden">
            <div class="px-6 py-4 border-b border-zinc-300">
                <h3 class="text-base font-bold text-zinc-950">Riwayat Transaksi</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($user->orders as $order)
                            <tr>
                                <td class="px-5 py-3.5 font-bold">{{ $order->order_number }}</td>
                                <td class="px-5 py-3.5 text-zinc-500">{{ $order->created_at->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5"><x-status-badge :status="$order->status" /></td>
                                <td class="px-5 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-amber-600 hover:underline">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-zinc-500">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
