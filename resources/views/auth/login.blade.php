@extends('layouts.guest')

@section('title', 'Masuk — RD Football Store')

@section('content')
<div class="bg-zinc-200 rounded-2xl shadow-xl border border-zinc-300 p-8">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-zinc-950">Masuk ke Akun Anda</h2>
        <p class="text-sm text-zinc-500 mt-1">Masukkan email dan kata sandi untuk mengakses katalog dan pesanan.</p>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-zinc-800 mb-1.5">Alamat Email</label>
            <div class="relative">
                <i data-lucide="mail" class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@email.com"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-zinc-800 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <i data-lucide="lock" class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="password" name="password" id="password" required
                    placeholder="••••••••"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-zinc-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-zinc-300 text-amber-600 focus:ring-amber-500">
                <span>Ingat saya</span>
            </label>
        </div>

        <button type="submit"
            class="w-full py-3 px-4 bg-zinc-950 hover:bg-red-600 text-white font-semibold rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
            <i data-lucide="log-in" class="w-4 h-4"></i>
            <span>Masuk Sekarang</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-600">
        Belum punya akun pelanggan?
        <a href="{{ route('register') }}" class="font-bold text-amber-600 hover:text-amber-700">Daftar Sekarang</a>
    </p>

    <div class="mt-6 pt-5 border-t border-zinc-100 text-xs text-zinc-500 space-y-1">
        <p class="font-semibold text-zinc-700">Akun Uji Lokal (Seeder):</p>
        <p>Admin: <code class="bg-zinc-100 px-1.5 py-0.5 rounded">admin@footballstore.id</code> / <code class="bg-zinc-100 px-1.5 py-0.5 rounded">password</code></p>
        <p>User: <code class="bg-zinc-100 px-1.5 py-0.5 rounded">budi@example.com</code> / <code class="bg-zinc-100 px-1.5 py-0.5 rounded">password</code></p>
    </div>
</div>
@endsection
