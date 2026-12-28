@extends('layouts.admin')

@section('title', 'Stok & Ukuran — RD Football Store')
@section('page-title', 'Pengelolaan Stok per Ukuran')

@section('content')
<div class="space-y-5">
    <form method="GET" action="{{ route('admin.stocks.index') }}" class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk atau SKU..."
            class="w-full sm:w-72 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
        <label class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-zinc-200 border border-zinc-300 text-sm cursor-pointer">
            <input type="checkbox" name="low_stock" value="1" @checked(request()->boolean('low_stock')) class="rounded border-zinc-300 text-amber-600">
            <span>Tampilkan Stok Menipis (&le; 5)</span>
        </label>
        <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl">Terapkan</button>
    </form>

    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3.5">Produk</th>
                        @foreach ($sizes as $size)
                            <th class="px-3 py-3.5 text-center">{{ $size }}</th>
                        @endforeach
                        <th class="px-5 py-3.5 text-center">Total</th>
                        <th class="px-5 py-3.5 text-right">Simpan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($products as $product)
                        @php $sizeMap = $product->sizes->pluck('stock', 'size'); @endphp
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-zinc-900">{{ $product->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $product->club->name }} · {{ $product->sku }}</p>
                            </td>
                            @foreach ($sizes as $size)
                                @php $val = (int) ($sizeMap[$size] ?? 0); @endphp
                                <td class="px-2 py-3.5 text-center">
                                    <input type="number" form="stock-form-{{ $product->id }}" name="stocks[{{ $size }}]" value="{{ $val }}" min="0"
                                        class="w-16 text-center px-2 py-1.5 rounded-lg border text-sm font-semibold {{ $val <= 3 ? 'border-amber-400 bg-amber-100 text-amber-700' : 'border-zinc-300' }}">
                                </td>
                            @endforeach
                            <td class="px-5 py-3.5 text-center font-extrabold text-zinc-900">
                                {{ $product->total_stock }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <form id="stock-form-{{ $product->id }}" method="POST" action="{{ route('admin.stocks.update', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-xs font-semibold transition">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-zinc-500">Tidak ada produk yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
