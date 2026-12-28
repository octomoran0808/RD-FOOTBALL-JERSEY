@extends('layouts.app')

@section('title', 'Keranjang Belanja — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950 mb-6">Keranjang Belanja</h1>

    @if ($cart->items->isEmpty())
        <div class="bg-zinc-200 rounded-3xl border border-zinc-300 p-12 text-center">
            <i data-lucide="shopping-cart" class="w-14 h-14 text-zinc-300 mx-auto mb-3"></i>
            <h2 class="text-lg font-bold text-zinc-900">Keranjang belanja masih kosong</h2>
            <p class="text-sm text-zinc-500 mt-1">Jelajahi katalog untuk menemukan jersey favorit Anda.</p>
            <a href="{{ route('catalog.index') }}" class="inline-flex items-center gap-2 mt-5 px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold transition">
                <span>Mulai Belanja</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-8 items-start">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach ($cart->items as $item)
                    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                        <a href="{{ route('catalog.show', $item->product) }}" class="w-24 h-28 rounded-xl overflow-hidden bg-zinc-900 border border-zinc-300 shrink-0">
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </a>

                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-amber-600 uppercase">{{ $item->product->club->name }}</p>
                            <a href="{{ route('catalog.show', $item->product) }}" class="font-bold text-zinc-950 hover:text-amber-600 block truncate">
                                {{ $item->product->name }}
                            </a>
                            <div class="mt-1 flex flex-wrap gap-2 text-xs text-zinc-500">
                                <span>Ukuran: <strong class="text-zinc-900">{{ $item->productSize->size }}</strong></span>
                                <span>·</span>
                                <span>Stok tersisa: {{ $item->productSize->stock }}</span>
                                @if ($item->custom_name || $item->custom_number)
                                    <span>·</span>
                                    <span class="font-semibold text-zinc-800">Custom: {{ $item->custom_name }} #{{ $item->custom_number }}</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm font-bold text-zinc-900">
                                Rp {{ number_format($item->unit_price, 0, ',', '.') }} <span class="text-xs font-normal text-zinc-500">/ pcs</span>
                            </p>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-1.5">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->productSize->stock }}"
                                    class="w-16 px-2 py-1.5 rounded-xl border border-zinc-300 text-center text-sm font-bold">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-semibold">Ubah</button>
                            </form>

                            <div class="text-right">
                                <p class="text-base font-extrabold text-zinc-950">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
                                <form method="POST" action="{{ route('cart.destroy', $item) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-amber-600 hover:underline mt-1">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Summary -->
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-5 sticky top-20">
                <h2 class="text-lg font-extrabold text-zinc-950">Ringkasan Belanja</h2>
                <div class="space-y-2.5 text-sm border-y border-zinc-100 py-4">
                    <div class="flex justify-between text-zinc-600">
                        <span>Total Item</span>
                        <span class="font-semibold text-zinc-900">{{ $cart->total_quantity }} pcs</span>
                    </div>
                    <div class="flex justify-between text-base font-extrabold text-zinc-950">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout.index') }}" class="w-full py-3.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-lg shadow-red-600/20">
                    <span>Lanjut ke Checkout</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('catalog.index') }}" class="block text-center text-xs font-semibold text-zinc-600 hover:text-zinc-950">
                    &larr; Lanjut Belanja Jersey Lainnya
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
