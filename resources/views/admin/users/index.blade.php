@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — RD Football Store')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau telepon..."
                class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500">
            <select name="role" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="user" @selected(request('role') === 'user')>User (Pelanggan)</option>
            </select>
            <select name="status" class="px-3.5 py-2 rounded-xl border border-zinc-300 bg-zinc-200 text-sm">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-zinc-900 hover:bg-zinc-800 text-white text-sm font-semibold rounded-xl transition">Filter</button>
            @if (request()->hasAny(['search', 'role', 'status']))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-sm text-zinc-600 hover:text-zinc-900">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition shrink-0">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pengguna</span>
        </a>
    </div>

    <div class="bg-zinc-200 rounded-2xl border border-zinc-300 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-100 text-xs uppercase text-zinc-500 border-b border-zinc-300">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Kontak</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Pesanan</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-zinc-100">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full {{ $user->isAdmin() ? 'bg-red-600 text-white' : 'bg-zinc-900 text-white' }} flex items-center justify-center text-xs font-bold shrink-0">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-zinc-900">
                                            {{ $user->name }}
                                            @if ($user->id === auth()->id())
                                                <span class="ml-1 text-[10px] px-2 py-0.5 rounded-full bg-zinc-200 text-zinc-700 font-semibold">Anda</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-zinc-500">Terdaftar {{ $user->created_at->format('d M Y') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="text-zinc-800">{{ $user->email }}</p>
                                <p class="text-xs text-zinc-500">{{ $user->phone ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5">
                                @if ($user->isAdmin())
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-zinc-950 text-white">Admin</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-700 border border-zinc-300">User</span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-zinc-700">{{ $user->orders_count }} transaksi</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$user->is_active ? 'active' : 'inactive'" />
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.users.show', $user) }}" class="p-1.5 rounded-lg text-zinc-600 hover:bg-zinc-100" title="Detail">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50" title="Edit">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    @if ($user->id !== auth()->id())
                                        <button type="button"
                                            data-confirm-action="{{ route('admin.users.destroy', $user) }}"
                                            data-confirm-method="DELETE"
                                            data-confirm-message="Hapus atau nonaktifkan pengguna '{{ $user->name }}'?"
                                            class="p-1.5 rounded-lg text-amber-600 hover:bg-amber-100" title="Hapus">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-zinc-500">Belum ada data pengguna yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-5 py-4 border-t border-zinc-300">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
