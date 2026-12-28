@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin — RD Football Store')
@section('page-title', 'Pengaturan Akun Admin')

@section('content')
<div class="max-w-2xl bg-zinc-200 rounded-2xl border border-zinc-300 p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-zinc-800 mb-1">Nama Administrator</label>
            <input type="text" name="name" value="{{ old('name', $admin->name) }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-zinc-800 mb-1">Email Administrator</label>
            <input type="email" name="email" value="{{ old('email', $admin->email) }}" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-semibold text-zinc-800 mb-1">Nomor Telepon</label>
            <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}"
                class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
        </div>
        <div class="pt-3 border-t border-zinc-300 grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" placeholder="Biarkan kosong jika tidak ubah"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
        </div>
        <div class="pt-2">
            <button type="submit" class="px-6 py-2.5 bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold rounded-xl transition">
                Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
