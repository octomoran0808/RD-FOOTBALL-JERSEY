@extends('layouts.app')

@section('title', 'Profil & Alamat — RD Football Store')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-8">
    <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950">Profil &amp; Alamat Pengiriman</h1>

    <div class="grid lg:grid-cols-2 gap-8 items-start">
        <!-- Account Info -->
        <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
            <h2 class="text-lg font-bold text-zinc-950">Informasi Akun</h2>
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                </div>
                <div class="grid sm:grid-cols-2 gap-3 pt-2 border-t border-zinc-100">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Kata Sandi Baru (Opsional)</label>
                        <input type="password" name="password" placeholder="Min. 8 karakter" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Konfirmasi Kata Sandi</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi sandi baru" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    </div>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold transition">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- Address Book -->
        <div class="space-y-6">
            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-lg font-bold text-zinc-950">Alamat Tersimpan</h2>
                <div class="space-y-3">
                    @forelse ($addresses as $addr)
                        <div class="p-4 rounded-xl border border-zinc-300 bg-zinc-100 flex items-start justify-between gap-3">
                            <div class="text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-zinc-950">{{ $addr->label }}</span>
                                    @if ($addr->is_default)
                                        <span class="px-2 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-bold">Utama</span>
                                    @endif
                                </div>
                                <p class="font-semibold text-zinc-800 mt-1">{{ $addr->recipient_name }} ({{ $addr->recipient_phone }})</p>
                                <p class="text-xs text-zinc-600 mt-0.5">{{ $addr->full_address }}</p>
                            </div>
                            <div class="flex flex-col items-end gap-1.5 shrink-0">
                                @if (! $addr->is_default)
                                    <form method="POST" action="{{ route('profile.addresses.default', $addr) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-xs font-semibold text-zinc-700 hover:text-amber-600">Jadikan Utama</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('profile.addresses.destroy', $addr) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-amber-600 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">Belum ada alamat pengiriman tersimpan.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 space-y-4">
                <h2 class="text-lg font-bold text-zinc-950">Tambah Alamat Baru</h2>
                <form method="POST" action="{{ route('profile.addresses.store') }}" class="space-y-3">
                    @csrf
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Label</label>
                            <input type="text" name="label" value="Rumah" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Penerima</label>
                            <input type="text" name="recipient_name" value="{{ $user->name }}" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">No. Telepon</label>
                            <input type="text" name="recipient_phone" value="{{ $user->phone }}" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Alamat Lengkap</label>
                        <textarea name="address_line" rows="2" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm"></textarea>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Kota</label>
                            <input type="text" name="city" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Provinsi</label>
                            <input type="text" name="province" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-zinc-700 mb-1">Kode Pos</label>
                            <input type="text" name="postal_code" required class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-xs font-semibold text-zinc-700">
                        <input type="checkbox" name="is_default" value="1" class="rounded border-zinc-300 text-amber-600">
                        <span>Jadikan alamat utama</span>
                    </label>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">
                        Simpan Alamat
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
