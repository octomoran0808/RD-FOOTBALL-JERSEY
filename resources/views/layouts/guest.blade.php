<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RD Football Store — Katalog & Penjualan Jersey')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rd.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}">
</head>
<body class="bg-zinc-950 text-zinc-100 min-h-screen flex flex-col justify-center">
    <div class="min-h-screen grid lg:grid-cols-2">
        <!-- Left Brand Panel -->
        <div class="hidden lg:flex flex-col justify-between p-12 bg-gradient-to-br from-zinc-950 via-zinc-900 to-zinc-950 border-r border-zinc-800 relative overflow-hidden">
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-red-600/15 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-red-600/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-black border border-zinc-700 p-2 flex items-center justify-center shadow-lg shadow-red-600/20">
                    <img src="{{ asset('images/logo-rd.png') }}" alt="RD Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <span class="text-xl font-extrabold tracking-tight text-white">RD FOOTBALL<span class="text-amber-500"> STORE</span></span>
                    <p class="text-xs text-zinc-400 uppercase tracking-widest">Official Jersey Specialist</p>
                </div>
            </div>

            <div class="relative z-10 space-y-6 max-w-lg">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-600/15 border border-amber-500/30 text-amber-400 text-xs font-semibold uppercase tracking-wider">
                    Koleksi Musim Terbaru 2025/2026
                </span>
                <h1 class="text-4xl font-extrabold text-white leading-tight">
                    Jersey Klub &amp; Tim Nasional Autentik dalam Satu Platform.
                </h1>
                <p class="text-zinc-400 leading-relaxed">
                    Temukan Home, Away, Third, Retro, hingga Custom Jersey pilihan terbaik dengan pilihan ukuran S hingga XXL dan pantau pengiriman pesanan Anda secara real-time.
                </p>
                <div class="grid grid-cols-3 gap-4 pt-4 border-t border-zinc-800">
                    <div>
                        <p class="text-2xl font-bold text-white">100%</p>
                        <p class="text-xs text-zinc-400">Kualitas Terjamin</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">S - XXL</p>
                        <p class="text-xs text-zinc-400">Stok Terupdate</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold text-white">24 Jam</p>
                        <p class="text-xs text-zinc-400">Verifikasi Cepat</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 text-xs text-zinc-500">
                &copy; {{ date('Y') }} RD Football Store Indonesia. Seluruh hak cipta dilindungi.
            </div>
        </div>

        <!-- Right Auth Form -->
        <div class="flex flex-col justify-center items-center px-6 py-12 bg-zinc-300 text-zinc-900">
            <div class="w-full max-w-md space-y-6">
                <div class="lg:hidden flex items-center justify-center gap-3 mb-4">
                    <div class="w-11 h-11 rounded-xl bg-black border border-zinc-800 p-1.5 flex items-center justify-center">
                        <img src="{{ asset('images/logo-rd.png') }}" alt="RD Logo" class="w-full h-full object-contain">
                    </div>
                    <span class="text-xl font-extrabold tracking-tight text-zinc-950">RD FOOTBALL<span class="text-amber-500"> STORE</span></span>
                </div>

                @include('components.flash-alert')

                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ asset('js/store.js') }}"></script>
</body>
</html>
