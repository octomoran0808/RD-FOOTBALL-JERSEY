@extends('layouts.admin')

@section('title', 'Dashboard Admin — RD Football Store')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-6">
    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Pendapatan</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-zinc-950">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-zinc-500">Dari transaksi pembayaran terverifikasi</p>
        </div>

        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Pesanan</span>
                <div class="w-9 h-9 rounded-xl bg-zinc-100 text-zinc-800 flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-zinc-950">{{ number_format($totalOrders) }}</p>
            <p class="mt-1 text-xs text-amber-600 font-medium">{{ $waitingPaymentCount }} menunggu bayar · {{ $waitingVerificationCount }} perlu verifikasi</p>
        </div>

        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Produk &amp; Kategori</span>
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                    <i data-lucide="shirt" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-zinc-950">{{ number_format($totalProducts) }} Jersey</p>
            <p class="mt-1 text-xs text-zinc-500">Tersebar di {{ $totalCategories }} kategori</p>
        </div>

        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-zinc-500">Total Pelanggan</span>
                <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <p class="mt-3 text-2xl font-extrabold text-zinc-950">{{ number_format($totalCustomers) }}</p>
            <p class="mt-1 text-xs text-zinc-500">Akun pelanggan terdaftar</p>
        </div>
    </div>

    <!-- Action alerts -->
    @if ($waitingVerificationCount > 0)
        <div class="bg-zinc-950 text-white rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center shrink-0">
                    <i data-lucide="bell-ring" class="w-5 h-5 text-white"></i>
                </div>
                <div>
                    <p class="font-bold text-sm">Ada {{ $waitingVerificationCount }} pembayaran menunggu verifikasi admin</p>
                    <p class="text-xs text-zinc-400">Segera periksa bukti transfer pelanggan agar pesanan dapat diproses.</p>
                </div>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition shrink-0 text-center">
                Periksa Pembayaran
            </a>
        </div>
    @endif

    <!-- Chart & Best Sellers -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-zinc-200 rounded-2xl border border-zinc-300 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-zinc-950">Grafik Penjualan 7 Hari Terakhir</h2>
                    <p class="text-xs text-zinc-500">Pendapatan dari transaksi yang telah diverifikasi berhasil</p>
                </div>
                <a href="{{ route('admin.reports.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Lihat Laporan Lengkap &rarr;</a>
            </div>
            <div class="h-72">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 shadow-xs">
            <h2 class="text-base font-bold text-zinc-950 mb-4">Produk Terlaris</h2>
            <div class="space-y-3">
                @forelse ($bestSellingProducts as $idx => $item)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-zinc-100 border border-zinc-100">
                        <div class="min-w-0 pr-3">
                            <p class="text-xs font-bold text-amber-600">#{{ $idx + 1 }} · {{ $item->club_name }}</p>
                            <p class="text-sm font-semibold text-zinc-900 truncate">{{ $item->product_name }}</p>
                            <p class="text-xs text-zinc-500">Rp {{ number_format($item->total_sales, 0, ',', '.') }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-zinc-950 text-white text-xs font-bold shrink-0">
                            {{ $item->total_sold }} terjual
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500 py-8 text-center">Belum ada data penjualan terverifikasi.</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-zinc-300 flex items-center justify-between">
            <h2 class="text-base font-bold text-zinc-950">Pesanan Terbaru</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Semua Pesanan &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-6 py-3">Invoice</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Pembayaran</th>
                        <th class="px-6 py-3">Status Pesanan</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-6 py-3.5 font-bold text-zinc-900">{{ $order->order_number }}</td>
                            <td class="px-6 py-3.5">{{ $order->user->name ?? $order->recipient_name }}</td>
                            <td class="px-6 py-3.5 text-zinc-500">{{ $order->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-6 py-3.5 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$order->payment?->status ?? 'menunggu_pembayaran'" />
                            </td>
                            <td class="px-6 py-3.5">
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-xs font-semibold text-zinc-900 hover:text-amber-600">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-zinc-500">Belum ada pesanan masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('salesChart');
    if (ctx && window.Chart) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: @json($chartRevenues),
                    backgroundColor: 'rgba(217, 119, 6, 0.85)',
                    borderRadius: 8,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => 'Rp ' + Number(value).toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    }
</script>
@endpush
