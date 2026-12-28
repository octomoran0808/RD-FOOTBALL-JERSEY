@extends('layouts.admin')

@section('title', 'Kategori Jersey — RD Football Store')
@section('page-title', 'Manajemen Kategori')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <!-- Add Category Form -->
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 shadow-xs h-fit">
        <h2 class="text-base font-bold text-zinc-950 mb-4">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Goalkeeper Jersey"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Deskripsi</label>
                <textarea name="description" rows="3" placeholder="Deskripsi singkat kategori..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-zinc-300 text-amber-600">
                <span>Kategori Aktif</span>
            </label>
            <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition">
                Simpan Kategori
            </button>
        </form>
    </div>

    <!-- Category List -->
    <div class="lg:col-span-2 bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-zinc-300 flex items-center justify-between gap-3">
            <form method="GET" action="{{ route('admin.categories.index') }}" class="flex gap-2 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                    class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-zinc-300 text-sm">
                <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3">Nama Kategori</th>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-zinc-900">{{ $category->name }}</p>
                                <p class="text-xs text-zinc-500">{{ $category->description ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 font-semibold">{{ $category->products_count }}</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$category->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        onclick="openEditCategory(@js(route('admin.categories.update', $category)), @js($category->name), @js($category->description), {{ $category->is_active ? 'true' : 'false' }})"
                                        class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button"
                                        data-confirm-action="{{ route('admin.categories.destroy', $category) }}"
                                        data-confirm-method="DELETE"
                                        data-confirm-message="Hapus kategori '{{ $category->name }}'?"
                                        class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-100" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-zinc-500">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $categories->links() }}
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div id="edit-category-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="bg-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-zinc-950 mb-4">Edit Kategori</h3>
        <form id="edit-category-form" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Nama Kategori</label>
                <input type="text" name="name" id="edit-cat-name" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Deskripsi</label>
                <textarea name="description" id="edit-cat-desc" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-sm text-zinc-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="edit-cat-active" value="1" class="rounded border-zinc-300 text-amber-600">
                <span>Kategori Aktif</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditCategory()" class="px-4 py-2 rounded-xl bg-zinc-100 text-zinc-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditCategory(actionUrl, name, desc, active) {
        const modal = document.getElementById('edit-category-modal');
        document.getElementById('edit-category-form').action = actionUrl;
        document.getElementById('edit-cat-name').value = name;
        document.getElementById('edit-cat-desc').value = desc || '';
        document.getElementById('edit-cat-active').checked = active;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditCategory() {
        const modal = document.getElementById('edit-category-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
