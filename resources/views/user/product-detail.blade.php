@extends('layouts.app')

@section('title', $product->name . ' — RD Football Store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-12">
    <!-- Breadcrumb -->
    <nav class="text-xs text-zinc-500 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-zinc-900">Beranda</a>
        <span>/</span>
        <a href="{{ route('catalog.index') }}" class="hover:text-zinc-900">Katalog</a>
        <span>/</span>
        <span class="text-zinc-900 font-semibold truncate">{{ $product->name }}</span>
    </nav>

    <div class="bg-zinc-200 rounded-3xl border border-zinc-300 p-6 sm:p-10 shadow-xs">
        <div class="grid lg:grid-cols-2 gap-10 items-start">
            <!-- Image -->
            <div class="rounded-2xl overflow-hidden bg-zinc-900 border border-zinc-300">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full aspect-[4/4.5] object-cover">
            </div>

            <!-- Info & Add to Cart -->
            <div class="space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-600 text-xs font-bold uppercase">{{ $product->club->name }}</span>
                        <span class="px-3 py-1 rounded-full bg-zinc-100 text-zinc-700 text-xs font-semibold">{{ $product->category->name }}</span>
                        <span class="px-3 py-1 rounded-full bg-zinc-950 text-white text-xs font-semibold">{{ $product->version_label }}</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-zinc-950">{{ $product->name }}</h1>
                    <p class="text-xs text-zinc-500 mt-1">SKU: {{ $product->sku }} · Musim {{ $product->season }} · Jenis {{ $product->jersey_type_label }}</p>
                </div>

                <div class="p-4 rounded-2xl bg-zinc-100 border border-zinc-300 flex items-baseline gap-3">
                    @if ($product->has_discount)
                        <span class="text-3xl font-extrabold text-amber-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</span>
                        <span class="text-base text-zinc-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <span class="ml-auto px-2.5 py-1 rounded-lg bg-red-600 text-white text-xs font-bold">Hemat {{ $product->discount_percentage }}%</span>
                    @else
                        <span class="text-3xl font-extrabold text-zinc-950">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    @endif
                </div>

                <p class="text-sm text-zinc-700 leading-relaxed">{{ $product->description }}</p>

                <form method="POST" action="{{ route('cart.store') }}" class="space-y-5 pt-2 border-t border-zinc-100">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <!-- Size Selection -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-sm font-bold text-zinc-900">Pilih Ukuran</label>
                            <span id="selected-stock-info" class="text-xs font-semibold text-zinc-500">Pilih ukuran untuk melihat stok</span>
                        </div>
                        <div class="grid grid-cols-5 gap-2.5">
                            @foreach ($product->sizes as $size)
                                <label class="relative {{ $size->stock <= 0 ? 'opacity-45 cursor-not-allowed' : 'cursor-pointer' }}">
                                    <input type="radio" name="product_size_id" value="{{ $size->id }}"
                                        data-stock="{{ $size->stock }}"
                                        onchange="updateSizeStock({{ $size->stock }}, '{{ $size->size }}')"
                                        @disabled($size->stock <= 0)
                                        required
                                        class="peer sr-only">
                                    <div class="py-3 px-2 rounded-xl border border-zinc-300 text-center peer-checked:border-amber-600 peer-checked:bg-amber-100 peer-checked:text-amber-700 hover:border-zinc-900 transition">
                                        <p class="text-sm font-extrabold">{{ $size->size }}</p>
                                        <p class="text-[10px] {{ $size->stock > 0 ? 'text-zinc-500' : 'text-amber-600 font-bold' }}">
                                            {{ $size->stock > 0 ? "Stok {$size->stock}" : 'Habis' }}
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if ($product->allow_custom_name)
                        <div class="p-4 rounded-2xl bg-zinc-100 border border-zinc-300 space-y-3">
                            <p class="text-xs font-bold uppercase tracking-wider text-zinc-700">Custom Nama &amp; Nomor Punggung (Opsional)</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div class="col-span-2">
                                    <input type="text" name="custom_name" value="{{ old('custom_name') }}" maxlength="15" placeholder="Nama Punggung (mis. MESSI)"
                                        class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm uppercase">
                                </div>
                                <div>
                                    <input type="text" name="custom_number" value="{{ old('custom_number') }}" maxlength="2" placeholder="No. (10)"
                                        class="w-full px-3 py-2 rounded-xl border border-zinc-300 text-sm">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Quantity & Submit -->
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex items-center border border-zinc-300 rounded-xl bg-zinc-200 w-fit">
                            <button type="button" onclick="adjustQty(-1)" class="px-3.5 py-2.5 text-zinc-700 hover:text-amber-600 font-bold">-</button>
                            <input type="number" name="quantity" id="detail-qty" value="1" min="1" max="20" class="w-14 text-center text-sm font-bold focus:outline-none">
                            <button type="button" onclick="adjustQty(1)" class="px-3.5 py-2.5 text-zinc-700 hover:text-amber-600 font-bold">+</button>
                        </div>

                        <button type="submit" id="add-to-cart-btn" @disabled($product->total_stock <= 0)
                            class="flex-1 py-3 px-6 rounded-xl bg-red-600 hover:bg-red-700 disabled:bg-zinc-300 disabled:cursor-not-allowed text-white font-bold text-sm transition flex items-center justify-center gap-2 shadow-lg shadow-red-600/20">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <span>{{ $product->total_stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if ($relatedProducts->isNotEmpty())
        <section class="space-y-5">
            <h2 class="text-xl font-extrabold text-zinc-950">Jersey Terkait Lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($relatedProducts as $rel)
                    <x-product-card :product="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    let currentMaxStock = {{ $product->total_stock > 0 ? 20 : 0 }};

    function updateSizeStock(stock, sizeLabel) {
        currentMaxStock = stock;
        const info = document.getElementById('selected-stock-info');
        const qtyInput = document.getElementById('detail-qty');
        info.textContent = `Ukuran ${sizeLabel}: tersedia ${stock} pcs`;
        info.className = 'text-xs font-bold text-emerald-600';
        qtyInput.max = stock;
        if (parseInt(qtyInput.value, 10) > stock) {
            qtyInput.value = Math.max(1, stock);
        }
    }

    function adjustQty(delta) {
        const qtyInput = document.getElementById('detail-qty');
        const current = parseInt(qtyInput.value || '1', 10);
        const next = Math.max(1, Math.min(currentMaxStock || 20, current + delta));
        qtyInput.value = next;
    }
</script>
@endpush
