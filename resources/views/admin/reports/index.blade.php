@extends('layouts.admin')

@section('title', 'Laporan Penjualan — RD Football Store')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="space-y-6">
    <!-- Filter & Actions -->
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4 no-print">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-xs font-semibold text-zinc-600 mb-1">Periode</label>
                <select name="period" id="report-period" onchange="toggleCustomDates()" class="px-3.5 py-2 rounded-xl border border-zinc-300 text-sm">
                    <option value="daily" @selected($period === 'daily')>Hari Ini</option>
                    <option value="weekly" @selected($period === 'weekly')>Minggu Ini</option>
                    <option value="monthly" @selected($period === 'monthly')>Bulan Ini</option>
                    <option value="yearly" @selected($period === 'yearly')>Tahun Ini</option>
                    <option value="custom" @selected($period === 'custom')>Rentang Tanggal</option>
                </select>
            </div>
            <div id="custom-dates-wrapper" class="{{ $period === 'custom' ? 'flex' : 'hidden' }} flex-wrap gap-3">
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-600 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold rounded-xl transition">Terapkan</button>
        </form>

        <div class="flex items-center gap-2.5">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-800 text-sm font-semibold">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak</span>
            </button>
            <a href="{{ route('admin.reports.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i>
                <span>Ekspor Excel (CSV)</span>
            </a>
        </div>
    </div>

    <!-- Print Header -->
    <div class="hidden print:block mb-4">
        <h2 class="text-xl font-bold">Laporan Penjualan — RD Football Store</h2>
        <p class="text-sm text-zinc-600">Periode: {{ $startDate->format('d M Y') }} s/d {{ $endDate->format('d M Y') }}</p>
    </div>

    <!-- Summary Cards -->
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5">
            <span class="text-xs font-semibold uppercase text-zinc-500">Total Pendapatan Valid</span>
            <p class="mt-2 text-2xl font-extrabold text-emerald-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="text-xs text-zinc-500 mt-1">{{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}</p>
        </div>
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5">
            <span class="text-xs font-semibold uppercase text-zinc-500">Total Transaksi Berhasil</span>
            <p class="mt-2 text-2xl font-extrabold text-zinc-950">{{ number_format($totalTransactions) }} Pesanan</p>
        </div>
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5">
            <span class="text-xs font-semibold uppercase text-zinc-500">Total Produk Terjual</span>
            <p class="mt-2 text-2xl font-extrabold text-zinc-950">{{ number_format($totalProductsSold) }} Jersey</p>
        </div>
    </div>

    <!-- Breakdown -->
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
            <h3 class="text-base font-bold text-zinc-950 mb-4">Produk Terlaris Periode Ini</h3>
            <div class="space-y-2.5">
                @forelse ($bestSellingProducts as $item)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-zinc-100 border border-zinc-100 text-sm">
                        <div>
                            <p class="font-bold text-zinc-900">{{ $item->product_name }}</p>
                            <p class="text-xs text-zinc-500">{{ $item->club_name }} · {{ $item->category_name }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-zinc-950">{{ $item->total_qty }} pcs</p>
                            <p class="text-xs text-emerald-600 font-semibold">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 py-6 text-center">Tidak ada penjualan pada periode ini.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
            <h3 class="text-base font-bold text-zinc-950 mb-4">Ringkasan Penjualan per Kategori</h3>
            <div class="space-y-2.5">
                @forelse ($categorySummary as $cat)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-zinc-100 border border-zinc-100 text-sm">
                        <span class="font-bold text-zinc-900">{{ $cat->category_name }}</span>
                        <div class="text-right">
                            <span class="text-xs text-zinc-500 mr-3">{{ $cat->total_qty }} pcs</span>
                            <span class="font-bold text-zinc-950">Rp {{ number_format($cat->total_sales, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 py-6 text-center">Belum ada data kategori terjual.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Transaction Table -->
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 overflow-hidden">
        <div class="px-6 py-4 border-b border-zinc-300">
            <h3 class="text-base font-bold text-zinc-950">Rincian Transaksi Berhasil</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3">Invoice</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Qty</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($transactions as $trx)
                        <tr>
                            <td class="px-5 py-3.5 font-bold">{{ $trx->order_number }}</td>
                            <td class="px-5 py-3.5 text-zinc-500">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3.5">{{ $trx->user->name ?? $trx->recipient_name }}</td>
                            <td class="px-5 py-3.5">{{ $trx->items->sum('quantity') }} pcs</td>
                            <td class="px-5 py-3.5 font-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5"><x-status-badge :status="$trx->status" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-500">Tidak ada transaksi valid pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300 no-print">
            {{ $transactions->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleCustomDates() {
        const period = document.getElementById('report-period').value;
        const wrapper = document.getElementById('custom-dates-wrapper');
        if (period === 'custom') {
            wrapper.classList.remove('hidden');
            wrapper.classList.add('flex');
        } else {
            wrapper.classList.add('hidden');
            wrapper.classList.remove('flex');
        }
    }
</script>
@endpush
