@extends('layouts.admin')

@section('title', 'Tambah Pengguna — RD Football Store')
@section('page-title', 'Tambah Pengguna Baru')

@section('content')
<div class="max-w-3xl bg-zinc-200 rounded-2xl border border-zinc-300 p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-6">
        @csrf
        @include('admin.users._form')

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-300">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">Simpan Pengguna</button>
        </div>
    </form>
</div>
@endsection
