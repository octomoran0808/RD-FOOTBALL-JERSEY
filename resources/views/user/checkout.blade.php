@extends('layouts.app')

@section('title', 'Checkout — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 mb-6">Checkout Pesanan</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="grid lg:grid-cols-3 gap-8 items-start">
        @csrf

        <div class="lg:col-span-2 space-y-6">
            <!-- Address Section -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-lg font-bold text-zinc-950">1. Alamat Pengiriman</h2>

                @if ($addresses->isNotEmpty())
                    <div class="space-y-2.5">
                        @foreach ($addresses as $addr)
                            <label class="flex items-start gap-3 p-4 rounded-xl border border-zinc-300 cursor-pointer hover:border-zinc-900 has-[:checked]:border-amber-600 has-[:checked]:bg-amber-100/60">
                                <input type="radio" name="address_id" value="{{ $addr->id }}"
                                    @checked(old('address_id', $addr->is_default ? $addr->id : null) == $addr->id)
                                    onchange="toggleNewAddress(false)"
                                    class="mt-1 text-amber-600 focus:ring-amber-500">
                                <div class="text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-zinc-950">{{ $addr->label }}</span>
                                        @if ($addr->is_default)
                                            <span class="px-2 py-0.5 rounded-full bg-zinc-950 text-white text-[10px] font-bold">Utama</span>
                                        @endif
                                    </div>
                                    <p class="font-semibold text-zinc-800 mt-0.5">{{ $addr->recipient_name }} ({{ $addr->recipient_phone }})</p>
                                    <p class="text-xs text-zinc-600 mt-0.5">{{ $addr->full_address }}</p>
                                </div>
                            </label>
                        @endforeach

                        <label class="flex items-center gap-3 p-3.5 rounded-xl border border-dashed border-zinc-300 cursor-pointer hover:border-zinc-900">
                            <input type="radio" name="address_id" value=""
                                @checked(old('address_id') === '' && $errors->any())
                                onchange="toggleNewAddress(true)"
                                class="text-amber-600 focus:ring-amber-500">
                            <span class="text-sm font-bold text-zinc-800">+ Gunakan Alamat Pengiriman Baru</span>
                        </label>
                    </div>
                @endif

                <div id="new-address-fields" class="{{ $addresses->isNotEmpty() && !(old('address_id') === '' && $errors->any()) ? 'hidden' : '' }} space-y-3 pt-3 border-t border-zinc-100">
                    <div class="grid sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">No. Telepon Penerima</label>
                            <input type="text" name="recipient_phone" value="{{ old('recipient_phone', auth()->user()->phone) }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Alamat Lengkap</label>
                        <textarea name="shipping_address" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan..." class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Kota / Kabupaten</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Provinsi</label>
                            <input type="text" name="shipping_province" value="{{ old('shipping_province') }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Kode Pos</label>
                            <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-zinc-700">
                        <input type="checkbox" name="save_address" value="1" checked class="rounded border-zinc-300 text-amber-600">
                        <span>Simpan alamat ini ke buku alamat saya</span>
                    </label>
                </div>
            </div>

            <!-- Shipping Method -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-lg font-bold text-zinc-950">2. Pilih Metode Pengiriman</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($couriers as $key => $info)
                        <label class="flex items-center justify-between p-4 rounded-xl border border-zinc-300 cursor-pointer hover:border-zinc-900 has-[:checked]:border-amber-600 has-[:checked]:bg-amber-100/60">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="shipping_method" value="{{ $key }}"
                                    data-cost="{{ $info['cost'] }}"
                                    onchange="updateCheckoutTotal({{ $info['cost'] }})"
                                    @checked(old('shipping_method', 'JNE REG') === $key)
                                    required class="text-amber-600">
                                <div>
                                    <p class="text-sm font-bold text-zinc-950">{{ $key }}</p>
                                    <p class="text-xs text-zinc-500">Estimasi {{ $info['eta'] }}</p>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-zinc-900">Rp {{ number_format($info['cost'], 0, ',', '.') }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-lg font-bold text-zinc-950">3. Pilih Metode Pembayaran (Transfer Manual)</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($paymentMethods as $code => $method)
                        <label class="flex items-center gap-3 p-4 rounded-xl border border-zinc-300 cursor-pointer hover:border-zinc-900 has-[:checked]:border-amber-600 has-[:checked]:bg-amber-100/60">
                            <input type="radio" name="payment_method" value="{{ $code }}"
                                @checked(old('payment_method', 'bca') === $code)
                                required class="text-amber-600">
                            <div>
                                <p class="text-sm font-bold text-zinc-950">{{ $method['label'] }}</p>
                                <p class="text-xs text-zinc-500">Verifikasi admin maksimal 1x24 jam</p>
                            </div>
                        </label>
                    @endforeach
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Catatan Pesanan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Tolong packing rapi" class="w-full px-3.5 py-2 rounded-xl border border-zinc-300 text-sm">
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-5 sticky top-20">
            <h2 class="text-lg font-extrabold text-zinc-950">Ringkasan Pesanan</h2>
            <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                @foreach ($cart->items as $item)
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <div class="min-w-0">
                            <p class="font-bold text-zinc-900 truncate">{{ $item->product->name }}</p>
                            <p class="text-xs text-zinc-500">
                                Size {{ $item->productSize->size }} · {{ $item->quantity }}x
                                @if ($item->custom_name) · {{ $item->custom_name }} #{{ $item->custom_number }} @endif
                            </p>
                        </div>
                        <span class="font-bold text-zinc-900 shrink-0">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="space-y-2 text-sm border-t border-zinc-300 pt-4">
                <div class="flex justify-between text-zinc-600">
                    <span>Subtotal ({{ $cart->total_quantity }} pcs)</span>
                    <span class="font-semibold text-zinc-900">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-zinc-600">
                    <span>Biaya Pengiriman</span>
                    <span id="checkout-shipping-display" class="font-semibold text-zinc-900">Rp 18.000</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-zinc-950 pt-2 border-t border-zinc-300">
                    <span>Total Pembayaran</span>
                    <span id="checkout-total-display" class="text-amber-600">Rp {{ number_format($cart->subtotal + 18000, 0, ',', '.') }}</span>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition shadow-lg shadow-red-600/20">
                Buat Pesanan Sekarang
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const subtotal = {{ (float) $cart->subtotal }};

    function updateCheckoutTotal(shippingCost) {
        const fmt = (num) => 'Rp ' + Number(num).toLocaleString('id-ID');
        document.getElementById('checkout-shipping-display').textContent = fmt(shippingCost);
        document.getElementById('checkout-total-display').textContent = fmt(subtotal + shippingCost);
    }

    function toggleNewAddress(show) {
        const el = document.getElementById('new-address-fields');
        if (!el) return;
        el.classList.toggle('hidden', !show);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checkedShip = document.querySelector('input[name="shipping_method"]:checked');
        if (checkedShip) {
            updateCheckoutTotal(parseFloat(checkedShip.dataset.cost || '18000'));
        }
    });
</script>
@endpush
