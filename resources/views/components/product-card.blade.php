@props(['product'])

@php
    $totalStock = $product->total_stock;
@endphp

<div class="jersey-card group bg-zinc-200 rounded-2xl border border-zinc-300 overflow-hidden flex flex-col">
    <a href="{{ route('catalog.show', $product) }}" class="relative block aspect-[4/4.6] bg-zinc-900 overflow-hidden">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="jersey-img w-full h-full object-cover">

        <div class="absolute top-3 left-3 flex flex-col gap-1.5">
            @if ($product->has_discount)
                <span class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-extrabold shadow-sm">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif
            <span class="px-2.5 py-1 rounded-lg bg-zinc-950/80 backdrop-blur-xs text-zinc-100 text-[10px] font-bold uppercase tracking-wider">
                {{ $product->version === 'player_version' ? 'Player Issue' : 'Fan Version' }}
            </span>
        </div>

        @if ($totalStock <= 0)
            <div class="absolute inset-0 bg-black/55 flex items-center justify-center">
                <span class="px-3.5 py-1.5 rounded-full bg-zinc-950 text-white text-xs font-bold uppercase tracking-wider border border-zinc-700">
                    Stok Habis
                </span>
            </div>
        @endif
    </a>

    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
        <div>
            <div class="flex items-center justify-between gap-2 text-[11px] font-bold uppercase tracking-wider">
                <span class="text-amber-600 truncate">{{ $product->club->name }}</span>
                <span class="text-zinc-400 shrink-0">{{ $product->season }}</span>
            </div>
            <a href="{{ route('catalog.show', $product) }}" class="mt-1 block text-sm font-bold text-zinc-950 group-hover:text-amber-600 transition line-clamp-2">
                {{ $product->name }}
            </a>
            <p class="mt-1 text-xs text-zinc-500">{{ $product->category->name }}</p>
        </div>

        <div class="pt-3 border-t border-zinc-100 space-y-2.5">
            <div class="flex items-baseline justify-between gap-2">
                <div>
                    @if ($product->has_discount)
                        <p class="text-base font-extrabold text-amber-600">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</p>
                        <p class="text-xs text-zinc-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @else
                        <p class="text-base font-extrabold text-zinc-950">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    @endif
                </div>
                <span class="text-[11px] font-semibold {{ $totalStock > 0 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $totalStock > 0 ? "Stok: {$totalStock}" : 'Habis' }}
                </span>
            </div>

            <a href="{{ route('catalog.show', $product) }}"
                class="w-full py-2 px-3 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-xs font-semibold transition flex items-center justify-center gap-1.5">
                <span>Lihat Detail</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</div>
