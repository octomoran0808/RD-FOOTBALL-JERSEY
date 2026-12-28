@php
    $product = $product ?? null;
    $existingStocks = $product ? $product->sizes->pluck('stock', 'size') : collect();
@endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Nama Produk Jersey</label>
        <input type="text" name="name" value="{{ old('name', $product?->name) }}" required
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Kode SKU</label>
        <input type="text" name="sku" value="{{ old('sku', $product?->sku) }}" required placeholder="Contoh: FJS-RM-2526-H"
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm uppercase">
    </div>
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Kategori</label>
        <select name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Klub / Tim Nasional</label>
        <select name="club_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            <option value="">-- Pilih Klub / Negara --</option>
            @foreach ($clubs as $club)
                <option value="{{ $club->id }}" @selected(old('club_id', $product?->club_id) == $club->id)>{{ $club->name }} ({{ $club->type_label }})</option>
            @endforeach
        </select>
    </div>
</div>

<div class="grid sm:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Musim</label>
        <input type="text" name="season" value="{{ old('season', $product?->season ?? '2025/2026') }}" required
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Jenis Jersey</label>
        <select name="jersey_type" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            @foreach (['home' => 'Home', 'away' => 'Away', 'third' => 'Third', 'retro' => 'Retro', 'custom' => 'Custom'] as $val => $lbl)
                <option value="{{ $val }}" @selected(old('jersey_type', $product?->jersey_type) === $val)>{{ $lbl }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Versi Jersey</label>
        <select name="version" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            <option value="fan_version" @selected(old('version', $product?->version) === 'fan_version')>Fan Version</option>
            <option value="player_version" @selected(old('version', $product?->version) === 'player_version')>Player Version</option>
        </select>
    </div>
</div>

<div class="grid sm:grid-cols-3 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Harga Normal (Rp)</label>
        <input type="number" name="price" value="{{ old('price', $product ? (int) $product->price : '') }}" min="1000" required
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Harga Diskon (Rp, Opsional)</label>
        <input type="number" name="discount_price" value="{{ old('discount_price', $product && $product->discount_price ? (int) $product->discount_price : '') }}" min="0"
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Status Produk</label>
        <select name="status" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            <option value="active" @selected(old('status', $product?->status ?? 'active') === 'active')>Aktif</option>
            <option value="inactive" @selected(old('status', $product?->status) === 'inactive')>Nonaktif</option>
            <option value="archived" @selected(old('status', $product?->status) === 'archived')>Diarsipkan</option>
        </select>
    </div>
</div>

<div>
    <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Deskripsi Lengkap</label>
    <textarea name="description" rows="4" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">{{ old('description', $product?->description) }}</textarea>
</div>

<div>
    <label class="block text-sm font-semibold text-zinc-800 mb-2">Stok per Ukuran (S - XXL)</label>
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        @foreach ($sizes as $size)
            <div class="p-3 rounded-xl bg-zinc-100 border border-zinc-300">
                <label class="block text-xs font-bold text-zinc-600 mb-1">Ukuran {{ $size }}</label>
                <input type="number" name="stocks[{{ $size }}]" value="{{ old("stocks.{$size}", $existingStocks[$size] ?? 0) }}" min="0" required
                    class="w-full px-2.5 py-1.5 rounded-lg border border-zinc-300 text-sm font-semibold">
            </div>
        @endforeach
    </div>
</div>

<div class="grid sm:grid-cols-2 gap-4 items-center">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Foto Produk (JPG/PNG/WEBP, maks 3MB)</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm text-zinc-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-zinc-900 file:text-white hover:file:bg-red-600">
        @if ($product?->image)
            <div class="mt-2 flex items-center gap-3">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-14 h-16 rounded-lg object-cover border border-zinc-300">
                <span class="text-xs text-zinc-500">Foto saat ini</span>
            </div>
        @endif
    </div>
    <div class="space-y-2.5 pt-2">
        <label class="flex items-center gap-2.5 text-sm font-medium text-zinc-700 cursor-pointer">
            <input type="hidden" name="allow_custom_name" value="0">
            <input type="checkbox" name="allow_custom_name" value="1" @checked(old('allow_custom_name', $product?->allow_custom_name)) class="rounded border-zinc-300 text-amber-600">
            <span>Dukung Custom Nama &amp; Nomor Punggung</span>
        </label>
        <label class="flex items-center gap-2.5 text-sm font-medium text-zinc-700 cursor-pointer">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product?->is_featured)) class="rounded border-zinc-300 text-amber-600">
            <span>Tampilkan di Rekomendasi / Unggulan Beranda</span>
        </label>
    </div>
</div>
