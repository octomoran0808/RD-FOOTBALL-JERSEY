@extends('layouts.guest')

@section('title', 'Daftar Akun — RD Football Store')

@section('content')
<div class="bg-zinc-200 rounded-2xl shadow-xl border border-zinc-300 p-8">
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-zinc-950">Buat Akun Pelanggan</h2>
        <p class="text-sm text-zinc-500 mt-1">Daftar gratis untuk mulai memesan jersey favorit Anda.</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-semibold text-zinc-800 mb-1.5">Nama Lengkap</label>
            <div class="relative">
                <i data-lucide="user" class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                    placeholder="Masukkan nama lengkap"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-zinc-800 mb-1.5">Alamat Email</label>
            <div class="relative">
                <i data-lucide="mail" class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <div>
            <label for="phone" class="block text-sm font-semibold text-zinc-800 mb-1.5">Nomor Telepon / WhatsApp</label>
            <div class="relative">
                <i data-lucide="phone" class="w-4 h-4 text-zinc-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                    placeholder="0812xxxxxxxx"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label for="password" class="block text-sm font-semibold text-zinc-800 mb-1.5">Kata Sandi</label>
                <input type="password" name="password" id="password" required
                    placeholder="Min. 8 karakter"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-zinc-800 mb-1.5">Ulangi Sandi</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                    placeholder="Konfirmasi sandi"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
            </div>
        </div>

        <button type="submit"
            class="w-full py-3 px-4 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-xl transition flex items-center justify-center gap-2 shadow-sm">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Daftar Akun</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-zinc-600">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-bold text-zinc-950 hover:text-amber-600">Masuk di sini</a>
    </p>
</div>
@endsection
