@extends('layouts.app')

@section('title', 'Pembayaran ' . $order->order_number . ' — RD Football Store')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-zinc-950">Pembayaran Pesanan</h1>
            <p class="text-sm text-zinc-500">Invoice: <strong class="text-zinc-900">{{ $order->order_number }}</strong></p>
        </div>
        <x-status-badge :status="$order->payment->status" />
    </div>

    @if ($order->payment->status === 'ditolak' && $order->payment->rejection_reason)
        <div class="p-4 rounded-2xl bg-amber-100 border border-amber-300 text-sm text-amber-800">
            <p class="font-bold">Pembayaran Sebelumnya Ditolak:</p>
            <p class="mt-0.5">{{ $order->payment->rejection_reason }}</p>
            <p class="text-xs mt-1 text-amber-600">Silakan periksa transfer Anda dan unggah ulang bukti pembayaran yang valid.</p>
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6">
        <!-- Transfer Instructions -->
        <div class="bg-zinc-950 text-white rounded-2xl p-6 space-y-5">
            <div>
                <p class="text-xs uppercase tracking-wider text-zinc-400">Total Tagihan</p>
                <p class="text-3xl font-extrabold text-amber-500 mt-1">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                @if ($order->expires_at && $order->payment->status === 'menunggu_pembayaran')
                    <p class="text-xs text-zinc-400 mt-1">Batas pembayaran: {{ $order->expires_at->format('d M Y, H:i') }}</p>
                @endif
            </div>

            <div class="p-4 rounded-xl bg-zinc-900 border border-zinc-800 space-y-2 text-sm">
                <p class="text-xs text-zinc-400 uppercase font-bold">Rekening Tujuan Utama ({{ $order->payment->method_label }})</p>
                <p class="text-lg font-extrabold tracking-wide">{{ $order->payment->method_details['account_number'] }}</p>
                <p class="text-zinc-300">a.n. {{ $order->payment->method_details['account_holder'] }}</p>
            </div>

            <div class="text-xs text-zinc-400 space-y-1.5">
                <p>1. Lakukan transfer sesuai nominal tagihan hingga digit terakhir.</p>
                <p>2. Simpan struk ATM / screenshot bukti transfer m-banking.</p>
                <p>3. Unggah bukti transfer pada formulir di samping agar admin dapat memverifikasi pembayaran Anda.</p>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6">
            @if ($order->payment->status === 'berhasil')
                <div class="text-center py-8 space-y-3">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto">
                        <i data-lucide="check" class="w-6 h-6"></i>
                    </div>
                    <h2 class="text-lg font-bold text-zinc-950">Pembayaran Terverifikasi!</h2>
                    <p class="text-sm text-zinc-500">Pembayaran Anda telah disetujui oleh admin. Pesanan sedang diproses.</p>
                    <a href="{{ route('orders.show', $order) }}" class="inline-block mt-2 px-5 py-2.5 rounded-xl bg-zinc-950 text-white text-sm font-semibold">Lihat Status Pesanan</a>
                </div>
            @elseif ($order->status === 'dibatalkan')
                <div class="text-center py-8 space-y-2">
                    <h2 class="text-lg font-bold text-amber-600">Pesanan Dibatalkan</h2>
                    <p class="text-sm text-zinc-500">Pesanan ini telah dibatalkan dan tidak menerima pembayaran.</p>
                </div>
            @else
                <h2 class="text-lg font-bold text-zinc-950 mb-4">Konfirmasi &amp; Unggah Bukti Transfer</h2>
                <form method="POST" action="{{ route('orders.payment.upload', $order) }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Metode Pembayaran</label>
                        <select name="payment_method" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                            @foreach ($paymentMethods as $code => $m)
                                <option value="{{ $code }}" @selected(old('payment_method', $order->payment->payment_method) === $code)>{{ $m['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Pemilik Rekening Pengirim</label>
                        <input type="text" name="sender_name" value="{{ old('sender_name', $order->payment->sender_name ?? auth()->user()->name) }}" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">No. Rekening / Akun E-Wallet Pengirim</label>
                        <input type="text" name="sender_account" value="{{ old('sender_account', $order->payment->sender_account) }}" required placeholder="Contoh: 1234567890"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Foto Bukti Transfer (JPG/PNG/WEBP, maks 3MB)</label>
                        <input type="file" name="proof_image" accept="image/*" required
                            class="w-full text-xs text-zinc-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:font-semibold file:bg-zinc-950 file:text-white hover:file:bg-red-600">
                    </div>
                    <button type="submit" class="w-full py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition">
                        Kirim Bukti Pembayaran
                    </button>
                </form>

                @if ($order->payment->proof_image)
                    <div class="mt-4 pt-4 border-t border-zinc-100">
                        <p class="text-xs font-semibold text-zinc-500 mb-2">Bukti Terunggah Saat Ini:</p>
                        <a href="{{ route('orders.payment.proof', $order) }}" target="_blank" class="text-xs font-bold text-amber-600 hover:underline">Lihat Bukti Pembayaran &rarr;</a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
