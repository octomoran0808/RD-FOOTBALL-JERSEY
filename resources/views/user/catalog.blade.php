@extends('layouts.app')

@section('title', 'Katalog Jersey — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Katalog Jersey Sepak Bola</h1>
            <p class="text-sm text-zinc-500 mt-1">Menampilkan {{ $products->total() }} koleksi jersey yang tersedia.</p>
        </div>

        <form method="GET" action="{{ route('catalog.index') }}" class="flex items-center gap-2">
            @foreach (request()->except(['sort', 'page']) as $key => $val)
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endforeach
            <label class="text-xs font-semibold text-zinc-500">Urutkan:</label>
            <select name="sort" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm font-semibold">
                <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                <option value="price_asc" @selected($sort === 'price_asc')>Harga Terendah</option>
                <option value="price_desc" @selected($sort === 'price_desc')>Harga Tertinggi</option>
            </select>
        </form>
    </div>

    <div class="grid lg:grid-cols-4 gap-6">
        <!-- Sidebar Filter -->
        <aside class="lg:col-span-1">
            <form method="GET" action="{{ route('catalog.index') }}" class="bg-zinc-200 rounded-2xl border border-zinc-300 p-5 space-y-4 sticky top-20">
                <div class="flex items-center justify-between pb-3 border-b border-zinc-100">
                    <h2 class="font-bold text-zinc-950 text-sm flex items-center gap-2">
                        <i data-lucide="sliders-horizontal" class="w-4 h-4 text-amber-600"></i>
                        <span>Filter Produk</span>
                    </h2>
                    <a href="{{ route('catalog.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Reset</a>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Kata Kunci</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama jersey atau klub..."
                        class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Klub / Tim Nasional</label>
                    <select name="club" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        <option value="">Semua Klub / Negara</option>
                        @foreach ($clubs as $club)
                            <option value="{{ $club->slug }}" @selected(request('club') === $club->slug)>{{ $club->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Musim</label>
                        <select name="season" class="w-full px-2.5 py-2 rounded-xl border border-zinc-300 text-sm">
                            <option value="">Semua</option>
                            @foreach ($seasons as $season)
                                <option value="{{ $season }}" @selected(request('season') === $season)>{{ $season }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Jenis</label>
                        <select name="jersey_type" class="w-full px-2.5 py-2 rounded-xl border border-zinc-300 text-sm">
                            <option value="">Semua</option>
                            @foreach (['home' => 'Home', 'away' => 'Away', 'third' => 'Third', 'retro' => 'Retro', 'custom' => 'Custom'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(request('jersey_type') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Ukuran Tersedia</label>
                    <select name="size" class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        <option value="">Semua Ukuran</option>
                        @foreach ($sizes as $size)
                            <option value="{{ $size }}" @selected(request('size') === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Harga Min</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0" class="w-full px-2.5 py-2 rounded-xl border border-zinc-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Harga Max</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="2000000" class="w-full px-2.5 py-2 rounded-xl border border-zinc-300 text-sm">
                    </div>
                </div>

                <label class="flex items-center gap-2 text-xs font-semibold text-zinc-700 cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) class="rounded border-zinc-300 text-amber-600">
                    <span>Hanya tampilkan stok tersedia</span>
                </label>

                <input type="hidden" name="sort" value="{{ $sort }}">
                <button type="submit" class="w-full py-2.5 bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold rounded-xl transition">
                    Terapkan Filter
                </button>
            </form>
        </aside>

        <!-- Product Grid -->
        <div class="lg:col-span-3 space-y-6">
            @if ($products->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
                <div>
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-12 text-center">
                    <i data-lucide="search-x" class="w-12 h-12 text-zinc-300 mx-auto mb-3"></i>
                    <h3 class="text-lg font-bold text-zinc-900">Jersey tidak ditemukan</h3>
                    <p class="text-sm text-zinc-500 mt-1">Coba ubah kata kunci atau reset filter pencarian Anda.</p>
                    <a href="{{ route('catalog.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold">Reset Filter</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
