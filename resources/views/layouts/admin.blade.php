<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel — RD Football Store')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rd.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body class="bg-zinc-300 text-zinc-900 min-h-screen">
    @php
        $pendingVerifications = \App\Models\Payment::where('status', 'menunggu_verifikasi')->count();
    @endphp

    <div id="admin-sidebar-backdrop" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden no-print"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-zinc-950 text-zinc-300 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 border-r border-zinc-800 no-print">
        <div class="h-16 px-5 flex items-center gap-3 border-b border-zinc-800 shrink-0">
            <div class="w-10 h-10 rounded-xl bg-black border border-zinc-700 p-1.5 flex items-center justify-center shrink-0">
                <img src="{{ asset('images/logo-rd.png') }}" alt="RD Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="text-base font-extrabold text-white tracking-tight">RD FOOTBALL<span class="text-amber-500"> STORE</span></span>
                <p class="text-[10px] text-zinc-400 uppercase tracking-widest">Admin Console</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
            @php
                $navItem = function (string $routePattern, string $route, string $icon, string $label, ?int $badge = null) {
                    $active = request()->routeIs($routePattern);
                    $classes = $active
                        ? 'bg-red-600 text-white shadow-sm shadow-red-600/30'
                        : 'text-zinc-400 hover:bg-zinc-900 hover:text-white';
                    return compact('route', 'icon', 'label', 'badge', 'classes');
                };

                $menus = [
                    $navItem('admin.dashboard', 'admin.dashboard', 'layout-dashboard', 'Dashboard'),
                    $navItem('admin.products.*', 'admin.products.index', 'shirt', 'Data Produk'),
                    $navItem('admin.categories.*', 'admin.categories.index', 'tags', 'Kategori'),
                    $navItem('admin.clubs.*', 'admin.clubs.index', 'flag', 'Klub & Negara'),
                    $navItem('admin.stocks.*', 'admin.stocks.index', 'boxes', 'Stok & Ukuran'),
                    $navItem('admin.customers.*', 'admin.customers.index', 'users', 'Data Pelanggan'),
                    $navItem('admin.users.*', 'admin.users.index', 'user-cog', 'Manajemen Pengguna'),
                    $navItem('admin.orders.*', 'admin.orders.index', 'shopping-bag', 'Data Pesanan'),
                    $navItem('admin.payments.*', 'admin.payments.index', 'credit-card', 'Verifikasi Bayar', $pendingVerifications > 0 ? $pendingVerifications : null),
                    $navItem('admin.shipping.*', 'admin.shipping.index', 'truck', 'Pengiriman'),
                    $navItem('admin.reports.*', 'admin.reports.index', 'bar-chart-3', 'Laporan Penjualan'),
                    $navItem('admin.settings.*', 'admin.settings.index', 'settings', 'Pengaturan Akun'),
                ];
            @endphp

            @foreach ($menus as $item)
                <a href="{{ route($item['route']) }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl font-medium transition {{ $item['classes'] }}">
                    <span class="flex items-center gap-3">
                        <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                        <span>{{ $item['label'] }}</span>
                    </span>
                    @if ($item['badge'])
                        <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-zinc-200 text-amber-600">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-zinc-800 shrink-0">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-full bg-zinc-800 flex items-center justify-center text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-zinc-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-zinc-900 hover:bg-red-600 text-zinc-300 hover:text-white text-xs font-semibold transition flex items-center justify-center gap-2">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="lg:pl-64 min-h-screen flex flex-col print-full">
        <header class="h-16 bg-zinc-200 border-b border-zinc-300 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-20 no-print">
            <div class="flex items-center gap-3">
                <button id="admin-sidebar-toggle" type="button" class="lg:hidden p-2 rounded-lg text-zinc-600 hover:bg-zinc-100">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-lg font-bold text-zinc-950">@yield('page-title', 'Dashboard Admin')</h1>
            </div>
            <div class="flex items-center gap-3 text-sm text-zinc-500">
                <span class="hidden sm:inline">{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8">
            @include('components.flash-alert')
            @yield('content')
        </main>
    </div>

    @include('components.confirm-modal')

    <script src="{{ asset('js/store.js') }}"></script>
    @stack('scripts')
</body>
</html>
