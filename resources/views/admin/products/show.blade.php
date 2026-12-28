@extends('layouts.admin')

@section('title', 'Detail Produk — RD Football Store')
@section('page-title', 'Detail Produk Jersey')

@section('content')
<div class="max-w-4xl bg-zinc-200 rounded-2xl border border-zinc-300 p-6 sm:p-8 shadow-xs">
    <div class="grid md:grid-cols-3 gap-6">
        <div>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full rounded-2xl border border-zinc-300 bg-zinc-900">
        </div>
        <div class="md:col-span-2 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-600">{{ $product->club->name }} · {{ $product->category->name }}</span>
                    <h2 class="text-2xl font-extrabold text-zinc-950 mt-1">{{ $product->name }}</h2>
                    <p class="text-xs text-zinc-500 mt-1">SKU: {{ $product->sku }} · Musim {{ $product->season }}</p>
                </div>
                <x-status-badge :status="$product->status" />
            </div>

            <div class="flex items-baseline gap-3">
                @if ($product->has_discount)
                    <span class="text-2xl font-extrabold text-amber-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                    <span class="text-sm text-zinc-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @else
                    <span class="text-2xl font-extrabold text-zinc-950">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-zinc-100 border border-zinc-300">
                    <span class="text-zinc-500">Jenis</span>
                    <p class="font-bold text-zinc-900 mt-0.5">{{ $product->jersey_type_label }}</p>
                </div>
                <div class="p-3 rounded-xl bg-zinc-100 border border-zinc-300">
                    <span class="text-zinc-500">Versi</span>
                    <p class="font-bold text-zinc-900 mt-0.5">{{ $product->version_label }}</p>
                </div>
                <div class="p-3 rounded-xl bg-zinc-100 border border-zinc-300">
                    <span class="text-zinc-500">Custom Name</span>
                    <p class="font-bold text-zinc-900 mt-0.5">{{ $product->allow_custom_name ? 'Ya' : 'Tidak' }}</p>
                </div>
            </div>

            <p class="text-sm text-zinc-700 leading-relaxed">{{ $product->description }}</p>

            <div>
                <p class="text-xs font-bold uppercase text-zinc-500 mb-2">Stok Tersedia per Ukuran</p>
                <div class="grid grid-cols-5 gap-2">
                    @foreach ($product->sizes as $size)
                        <div class="p-2.5 rounded-xl text-center border {{ $size->stock > 0 ? 'bg-zinc-100 border-zinc-300' : 'bg-amber-100 border-amber-300' }}">
                            <p class="text-xs font-bold text-zinc-500">{{ $size->size }}</p>
                            <p class="text-base font-extrabold {{ $size->stock > 0 ? 'text-zinc-950' : 'text-amber-600' }}">{{ $size->stock }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 flex gap-3">
                <a href="{{ route('admin.products.edit', $product) }}" class="px-5 py-2.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold transition">Edit Produk</a>
                <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-sm font-semibold">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
