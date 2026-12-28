@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran — RD Football Store')
@section('page-title', 'Verifikasi Pembayaran Pelanggan')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="flex flex-wrap items-center gap-2.5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari invoice atau nama pelanggan..."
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
                        <th class="px-5 py-3.5">Pesanan</th>
                        <th class="px-5 py-3.5">Metode &amp; Pengirim</th>
                        <th class="px-5 py-3.5">Nominal</th>
                        <th class="px-5 py-3.5">Bukti Transfer</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($payments as $payment)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('admin.orders.show', $payment->order) }}" class="font-bold text-zinc-900 hover:text-amber-600">
                                    {{ $payment->order->order_number }}
                                </a>
                                <p class="text-xs text-zinc-500">{{ $payment->order->user->name ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-zinc-800">{{ $payment->method_label }}</p>
                                <p class="text-xs text-zinc-500">{{ $payment->sender_name ?? '-' }} ({{ $payment->sender_account ?? '-' }})</p>
                            </td>
                            <td class="px-5 py-3.5 font-bold text-zinc-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5">
                                @if ($payment->proof_image)
                                    <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-xs font-semibold text-zinc-800">
                                        <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                        <span>Lihat Bukti</span>
                                    </a>
                                @else
                                    <span class="text-xs text-zinc-400">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$payment->status" />
                                @if ($payment->rejection_reason)
                                    <p class="text-[11px] text-amber-600 mt-1 max-w-xs">{{ $payment->rejection_reason }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                @if ($payment->status !== 'berhasil' && $payment->order->status !== 'dibatalkan')
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                            @csrf
                                            <input type="hidden" name="decision" value="approve">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                Terima
                                            </button>
                                        </form>
                                        <button type="button" onclick="openRejectModal(@js(route('admin.payments.verify', $payment)))"
                                            class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-600 text-xs font-semibold">
                                            Tolak
                                        </button>
                                    </div>
                                @else
                                    <span class="text-xs text-zinc-400">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-500">Belum ada data pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $payments->links() }}
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-payment-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="bg-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-zinc-950 mb-2">Tolak Pembayaran</h3>
        <p class="text-xs text-zinc-500 mb-4">Masukkan alasan penolakan agar pelanggan mengetahui kesalahan transfer.</p>
        <form id="reject-payment-form" method="POST" action="" class="space-y-4">
            @csrf
            <input type="hidden" name="decision" value="reject">
            <textarea name="rejection_reason" rows="3" required placeholder="Contoh: Nominal transfer kurang atau foto bukti buram."
                class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm"></textarea>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2 rounded-xl bg-zinc-100 text-zinc-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">Tolak Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openRejectModal(actionUrl) {
        const modal = document.getElementById('reject-payment-modal');
        document.getElementById('reject-payment-form').action = actionUrl;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeRejectModal() {
        const modal = document.getElementById('reject-payment-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
