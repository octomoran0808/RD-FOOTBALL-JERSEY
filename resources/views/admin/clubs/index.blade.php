@extends('layouts.admin')

@section('title', 'Klub & Tim Nasional — RD Football Store')
@section('page-title', 'Manajemen Klub & Tim Nasional')

@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <!-- Add Club Form -->
    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 p-6 shadow-xs h-fit">
        <h2 class="text-base font-bold text-zinc-950 mb-4">Tambah Klub / Tim Nasional</h2>
        <form method="POST" action="{{ route('admin.clubs.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Nama Klub / Negara</label>
                <input type="text" name="name" required placeholder="Contoh: Inter Milan / Jepang"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Jenis</label>
                <select name="type" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    <option value="club">Klub Sepak Bola</option>
                    <option value="national_team">Tim Nasional</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Negara</label>
                <input type="text" name="country" required placeholder="Contoh: Italia"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Kompetisi / Konfederasi</label>
                <input type="text" name="league" placeholder="Contoh: Serie A / UEFA"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Logo Klub (Opsional)</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-xs text-zinc-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-zinc-900 file:text-white">
            </div>
            <label class="flex items-center gap-2 text-sm text-zinc-700 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-zinc-300 text-amber-600">
                <span>Aktif</span>
            </label>
            <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition">
                Simpan Data
            </button>
        </form>
    </div>

    <!-- Club List -->
    <div class="lg:col-span-2 bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-zinc-300">
            <form method="GET" action="{{ route('admin.clubs.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, negara, atau liga..."
                    class="w-full sm:w-60 px-3.5 py-2 rounded-xl border border-zinc-300 text-sm">
                <select name="type" class="px-3.5 py-2 rounded-xl border border-zinc-300 text-sm">
                    <option value="">Semua Jenis</option>
                    <option value="club" @selected(request('type') === 'club')>Klub</option>
                    <option value="national_team" @selected(request('type') === 'national_team')>Tim Nasional</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-zinc-900 text-white text-sm font-semibold rounded-xl">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3">Klub / Negara</th>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Kompetisi</th>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($clubs as $club)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($club->logo_url)
                                        <img src="{{ $club->logo_url }}" alt="{{ $club->name }}" class="w-9 h-9 rounded-lg object-contain border border-zinc-300 bg-zinc-200">
                                    @else
                                        <div class="w-9 h-9 rounded-lg bg-zinc-900 text-white flex items-center justify-center text-xs font-bold">
                                            {{ strtoupper(substr($club->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-zinc-900">{{ $club->name }}</p>
                                        <p class="text-xs text-zinc-500">{{ $club->country }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-zinc-700">{{ $club->type_label }}</td>
                            <td class="px-5 py-3.5 text-zinc-600">{{ $club->league ?? '-' }}</td>
                            <td class="px-5 py-3.5 font-semibold">{{ $club->products_count }}</td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button type="button"
                                        onclick="openEditClub(@js(route('admin.clubs.update', $club)), @js($club->name), @js($club->type), @js($club->country), @js($club->league), {{ $club->is_active ? 'true' : 'false' }})"
                                        class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </button>
                                    <button type="button"
                                        data-confirm-action="{{ route('admin.clubs.destroy', $club) }}"
                                        data-confirm-method="DELETE"
                                        data-confirm-message="Hapus data '{{ $club->name }}'?"
                                        class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-100" title="Hapus">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-zinc-500">Belum ada data klub atau tim nasional.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $clubs->links() }}
        </div>
    </div>
</div>

<!-- Edit Club Modal -->
<div id="edit-club-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="bg-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-2xl">
        <h3 class="text-lg font-bold text-zinc-950 mb-4">Edit Klub / Tim Nasional</h3>
        <form id="edit-club-form" method="POST" action="" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Nama</label>
                <input type="text" name="name" id="edit-club-name" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Jenis</label>
                <select name="type" id="edit-club-type" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                    <option value="club">Klub Sepak Bola</option>
                    <option value="national_team">Tim Nasional</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-semibold text-zinc-800 mb-1">Negara</label>
                    <input type="text" name="country" id="edit-club-country" required class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-zinc-800 mb-1">Kompetisi</label>
                    <input type="text" name="league" id="edit-club-league" class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-zinc-800 mb-1">Ganti Logo (Opsional)</label>
                <input type="file" name="logo" accept="image/*" class="w-full text-xs text-zinc-600">
            </div>
            <label class="flex items-center gap-2 text-sm text-zinc-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="edit-club-active" value="1" class="rounded border-zinc-300 text-amber-600">
                <span>Aktif</span>
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditClub()" class="px-4 py-2 rounded-xl bg-zinc-100 text-zinc-700 text-sm font-semibold">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-zinc-950 hover:bg-red-600 text-white text-sm font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openEditClub(actionUrl, name, type, country, league, active) {
        const modal = document.getElementById('edit-club-modal');
        document.getElementById('edit-club-form').action = actionUrl;
        document.getElementById('edit-club-name').value = name;
        document.getElementById('edit-club-type').value = type;
        document.getElementById('edit-club-country').value = country;
        document.getElementById('edit-club-league').value = league || '';
        document.getElementById('edit-club-active').checked = active;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditClub() {
        const modal = document.getElementById('edit-club-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
