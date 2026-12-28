@extends('layouts.app')

@section('title', 'Beranda — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-14">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-zinc-950 text-white p-8 sm:p-12 lg:p-16 shadow-2xl">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-red-600/25 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-12 w-72 h-72 bg-red-600/10 rounded-full blur-2xl"></div>

        <div class="relative z-10 grid lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-600/20 border border-amber-500/40 text-amber-400 text-xs font-bold uppercase tracking-wider">
                    Koleksi Terbaru Musim 2025/2026
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
                    Tunjukkan Kebanggaan Tim Favorit Anda.
                </h1>
                <p class="text-zinc-300 text-sm sm:text-base max-w-xl leading-relaxed">
                    Jelajahi katalog jersey resmi klub top Eropa, tim nasional, edisi retro klasik, hingga jersey kustom dengan pilihan ukuran S sampai XXL.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-sm transition inline-flex items-center gap-2 shadow-lg shadow-red-600/30">
                        <span>Jelajahi Katalog</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="{{ route('catalog.index', ['category' => 'custom-jersey']) }}" class="px-6 py-3 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-700 text-white font-semibold text-sm transition">
                        Custom Nama &amp; Nomor
                    </a>
                </div>
            </div>

            <div class="hidden lg:grid grid-cols-2 gap-4">
                @foreach ($recommendedProducts->take(2) as $heroItem)
                    <a href="{{ route('catalog.show', $heroItem) }}" class="group rounded-2xl bg-zinc-900/90 border border-zinc-800 p-4 hover:border-amber-500/60 transition">
                        <img src="{{ $heroItem->image_url }}" alt="{{ $heroItem->name }}" class="w-full aspect-[4/4.2] object-cover rounded-xl mb-3 group-hover:scale-[1.02] transition">
                        <p class="text-xs font-bold text-amber-400">{{ $heroItem->club->name }}</p>
                        <p class="text-sm font-bold text-white truncate">{{ $heroItem->name }}</p>
                        <p class="text-sm font-extrabold text-zinc-200 mt-1">Rp {{ number_format($heroItem->effective_price, 0, ',', '.') }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Category Pills -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-950">Kategori Jersey</h2>
            <a href="{{ route('catalog.index') }}" class="text-sm font-semibold text-amber-600 hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', ['category' => $category->slug]) }}"
                    class="p-4 rounded-2xl bg-zinc-200 border border-zinc-300 hover:border-amber-500 hover:shadow-md transition text-center group">
                    <p class="text-sm font-bold text-zinc-900 group-hover:text-amber-600 transition">{{ $category->name }}</p>
                    <p class="text-xs text-zinc-400 mt-1">{{ $category->products_count }} produk</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Latest Jerseys -->
    <section class="space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-950">Produk Terbaru</h2>
                <p class="text-sm text-zinc-500">Rilisan terkini musim ini siap dikirim ke rumah Anda.</p>
            </div>
            <a href="{{ route('catalog.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-amber-600 hover:underline">Lihat Katalog &rarr;</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($latestProducts as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-zinc-950">Produk Terlaris &amp; Promo</h2>
                <p class="text-sm text-zinc-500">Jersey paling banyak diminati para kolektor dan suporter.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($bestSellers as $product)
                <x-product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <!-- Clubs & National Teams -->
    <section class="bg-zinc-200 rounded-3xl border border-zinc-300 p-6 sm:p-8 space-y-6">
        <div class="grid lg:grid-cols-2 gap-8">
            <div>
                <h3 class="text-lg font-extrabold text-zinc-950 mb-3">Klub Populer</h3>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($clubs as $club)
                        <a href="{{ route('catalog.index', ['club' => $club->slug]) }}"
                            class="px-4 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-950 hover:text-white text-sm font-semibold text-zinc-800 transition">
                            {{ $club->name }}
                        </a>
                    @endforeach
                </div>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-zinc-950 mb-3">Tim Nasional</h3>
                <div class="flex flex-wrap gap-2.5">
                    @foreach ($nationalTeams as $team)
                        <a href="{{ route('catalog.index', ['club' => $team->slug]) }}"
                            class="px-4 py-2 rounded-xl bg-amber-100 hover:bg-amber-600 hover:text-white text-sm font-semibold text-amber-700 transition">
                            {{ $team->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
