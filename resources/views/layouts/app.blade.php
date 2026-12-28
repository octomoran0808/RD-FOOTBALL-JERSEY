<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RD Football Store — Jersey Sepak Bola Resmi')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rd.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body class="bg-zinc-300 text-zinc-900 min-h-screen flex flex-col">
    @php
        $navCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
        $cartCount = 0;
        if (auth()->check() && auth()->user()->isUser()) {
            $cart = auth()->user()->cart()->withSum('items', 'quantity')->first();
            $cartCount = (int) ($cart?->items_sum_quantity ?? 0);
        }
    @endphp

    <!-- Top Navbar -->
    <header class="sticky top-0 z-30 bg-zinc-950 text-white border-b border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-10 h-10 rounded-xl bg-black border border-zinc-700 p-1.5 flex items-center justify-center shadow-md shadow-red-600/20">
                    <img src="{{ asset('images/logo-rd.png') }}" alt="RD Logo" class="w-full h-full object-contain">
                </div>
                <span class="text-lg font-extrabold tracking-tight">RD FOOTBALL<span class="text-amber-500"> STORE</span></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-amber-500 font-semibold' : 'text-zinc-300 hover:text-white' }} transition">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'text-amber-500 font-semibold' : 'text-zinc-300 hover:text-white' }} transition">
                    Katalog Jersey
                </a>
                <div class="relative group">
                    <button type="button" class="inline-flex items-center gap-1 text-zinc-300 hover:text-white transition py-2">
                        <span>Kategori</span>
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </button>
                    <div class="absolute left-0 top-full w-56 rounded-2xl bg-zinc-200 text-zinc-900 shadow-xl border border-zinc-300 py-2 hidden group-hover:block">
                        @foreach ($navCategories as $cat)
                            <a href="{{ route('catalog.index', ['category' => $cat->slug]) }}" class="block px-4 py-2 text-sm hover:bg-zinc-100 hover:text-amber-600 font-medium">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'text-amber-500 font-semibold' : 'text-zinc-300 hover:text-white' }} transition">
                    Riwayat Pesanan
                </a>
            </nav>

            <!-- Search Bar (Desktop) -->
            <form method="GET" action="{{ route('catalog.index') }}" class="hidden lg:flex items-center flex-1 max-w-xs">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari klub atau jersey..."
                        class="w-full pl-9 pr-3 py-1.5 rounded-xl bg-zinc-900 border border-zinc-800 text-sm text-white placeholder-zinc-400 focus:outline-none focus:border-amber-500">
                    <i data-lucide="search" class="w-4 h-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                </div>
            </form>

            <!-- Actions -->
            <div class="flex items-center gap-2.5">
                <a href="{{ route('cart.index') }}" class="relative p-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-zinc-200 transition" title="Keranjang Belanja">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-red-600 text-white text-[11px] font-bold flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <div class="relative group hidden sm:block">
                    <button type="button" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-sm font-medium transition">
                        <span class="w-6 h-6 rounded-full bg-red-600 text-white text-xs font-bold flex items-center justify-center">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="max-w-28 truncate">{{ auth()->user()->name }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-zinc-400"></i>
                    </button>
                    <div class="absolute right-0 top-full pt-1 w-48 hidden group-hover:block">
                        <div class="rounded-2xl bg-zinc-200 text-zinc-900 shadow-xl border border-zinc-300 py-2">
                            <a href="{{ route('profile.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-zinc-100 font-medium">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span>Profil &amp; Alamat</span>
                            </a>
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-zinc-100 font-medium">
                                <i data-lucide="package" class="w-4 h-4"></i>
                                <span>Pesanan Saya</span>
                            </a>
                            <div class="my-1 border-t border-zinc-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-amber-600 hover:bg-amber-100 font-semibold">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <button id="mobile-menu-toggle" type="button" class="md:hidden p-2 rounded-xl bg-zinc-900 text-zinc-200">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-zinc-800 bg-zinc-950 px-4 py-4 space-y-3">
            <form method="GET" action="{{ route('catalog.index') }}">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari klub atau jersey..."
                    class="w-full px-3.5 py-2 rounded-xl bg-zinc-900 border border-zinc-800 text-sm text-white">
            </form>
            <div class="flex flex-col space-y-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl hover:bg-zinc-900">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="px-3 py-2 rounded-xl hover:bg-zinc-900">Katalog Jersey</a>
                <a href="{{ route('orders.index') }}" class="px-3 py-2 rounded-xl hover:bg-zinc-900">Riwayat Pesanan</a>
                <a href="{{ route('profile.index') }}" class="px-3 py-2 rounded-xl hover:bg-zinc-900">Profil &amp; Alamat</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-xl text-amber-400 hover:bg-zinc-900 font-semibold">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <!-- Page Body -->
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
            @include('components.flash-alert')
        </div>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-16 bg-zinc-950 text-zinc-400 border-t border-zinc-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2 space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-lg bg-black border border-zinc-800 p-1.5 flex items-center justify-center">
                        <img src="{{ asset('images/logo-rd.png') }}" alt="RD Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="text-lg font-extrabold text-white tracking-tight">RD FOOTBALL<span class="text-amber-500"> STORE</span></span>
                </div>
                <p class="text-sm text-zinc-400 max-w-md leading-relaxed">
                    Platform katalog dan penjualan jersey sepak bola terpercaya. Menyediakan jersey klub Eropa, tim nasional, retro legendaris, serta layanan custom nama dan nomor punggung.
                </p>
            </div>
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Navigasi</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-white transition">Katalog Jersey</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Keranjang Belanja</a></li>
                    <li><a href="{{ route('orders.index') }}" class="hover:text-white transition">Riwayat Pesanan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-3">Hubungi Kami</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-amber-500"></i> support@footballstore.id</li>
                    <li class="flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4 text-amber-500"></i> +62 812-8800-2026</li>
                    <li class="flex items-center gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-amber-500"></i> Jakarta Selatan, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-zinc-900 py-5 text-center text-xs text-zinc-500">
            &copy; {{ date('Y') }} RD Football Store Indonesia. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    @include('components.confirm-modal')

    <script src="{{ asset('js/store.js') }}"></script>
    @stack('scripts')
</body>
</html>
