@extends('layouts.admin')

@section('title', 'Data Pelanggan — RD Football Store')
@section('page-title', 'Data Pelanggan')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau nomor telepon..."
            class="w-full sm:w-80 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
        <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl">Cari</button>
    </form>

    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Jumlah Pesanan</th>
                        <th class="px-5 py-3.5">Total Belanja Valid</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-zinc-900">{{ $customer->name }}</p>
                                <p class="text-xs text-zinc-500">Bergabung {{ $customer->created_at->format('d M Y') }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-zinc-800">{{ $customer->email }}</p>
                                <p class="text-xs text-zinc-500">{{ $customer->phone ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-semibold">{{ $customer->orders_count }} transaksi</td>
                            <td class="px-5 py-3.5 font-bold text-zinc-900">Rp {{ number_format($customer->total_spent ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$customer->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="px-3 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-xs font-semibold text-zinc-800">Detail</a>
                                    <form method="POST" action="{{ route('admin.customers.toggle', $customer) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ $customer->is_active ? 'bg-amber-100 text-amber-600 hover:bg-amber-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                                            {{ $customer->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-500">Belum ada pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $customers->links() }}
        </div>
    </div>
</div>
@endsection
