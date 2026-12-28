@extends('layouts.admin')

@section('title', 'Edit Produk Jersey — RD Football Store')
@section('page-title', 'Edit Produk Jersey')

@section('content')
<div class="max-w-4xl bg-zinc-200 rounded-2xl border border-zinc-300 p-6 sm:p-8 shadow-xs">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['product' => $product])

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-zinc-300">
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2.5 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-sm font-semibold">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold transition">Perbarui Produk</button>
        </div>
    </form>
</div>
@endsection
