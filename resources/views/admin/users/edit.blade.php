@extends('layouts.admin')

@section('title', 'Edit Pengguna — RD Football Store')
@section('page-title', 'Edit Data Pengguna')

@section('content')
<div class="max-w-3xl bg-zinc-200 rounded-2xl border border-zinc-300 p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.users._form', ['user' => $user])

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-300">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold transition">Perbarui Pengguna</button>
        </div>
    </form>
</div>
@endsection
