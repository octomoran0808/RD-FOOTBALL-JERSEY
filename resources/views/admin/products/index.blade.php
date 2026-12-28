@extends('layouts.admin')

@section('title', 'Data Produk Jersey — RD Football Store')
@section('page-title', 'Manajemen Produk Jersey')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama jersey, SKU, atau klub..."
                class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
            <select name="category_id" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="status" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
                <option value="archived" @selected(request('status') === 'archived')>Diarsipkan</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold rounded-xl transition">Filter</button>
            @if (request()->hasAny(['search', 'category_id', 'status']))
                <a href="{{ route('admin.products.index') }}" class="px-3 py-2 text-sm text-zinc-600 hover:text-zinc-900">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3.5">Produk</th>
                        <th class="px-5 py-3.5">Kategori &amp; Klub</th>
                        <th class="px-5 py-3.5">Musim / Versi</th>
                        <th class="px-5 py-3.5">Harga</th>
                        <th class="px-5 py-3.5">Total Stok</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-14 rounded-lg object-cover bg-zinc-900 border border-zinc-300 shrink-0">
                                    <div>
                                        <p class="font-bold text-zinc-900">{{ $product->name }}</p>
                                        <p class="text-xs text-zinc-500">SKU: {{ $product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-zinc-800">{{ $product->club->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $product->category->name }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-zinc-800">{{ $product->season }} · {{ $product->jersey_type_label }}</p>
                                <p class="text-xs text-zinc-500">{{ $product->version_label }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($product->has_discount)
                                    <p class="font-bold text-amber-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</p>
                                    <p class="text-xs text-zinc-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @else
                                    <p class="font-bold text-zinc-900">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-semibold {{ $product->total_stock <= 5 ? 'text-amber-600' : 'text-zinc-800' }}">
                                {{ $product->total_stock }} pcs
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$product->status" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.products.show', $product) }}" class="p-1.5 rounded-lg text-zinc-600 hover:bg-zinc-100" title="Detail">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <button type="button"
                                        data-confirm-action="{{ route('admin.products.destroy', $product) }}"
                                        data-confirm-method="DELETE"
                                        data-confirm-message="Hapus atau arsipkan produk '{{ $product->name }}'?"
                                        class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-100" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-zinc-500">Belum ada produk jersey yang sesuai.</td>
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
