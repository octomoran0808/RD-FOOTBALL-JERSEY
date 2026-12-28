@php
    $user = $user ?? null;
    $isSelf = $user && $user->id === auth()->id();
@endphp

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user?->name) }}" required
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Alamat Email</label>
        <input type="email" name="email" value="{{ old('email', $user?->email) }}" required
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Nomor Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $user?->phone) }}" placeholder="0812xxxxxxxx"
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Role Akun</label>
        <select name="role" required @disabled($isSelf) class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm disabled:bg-zinc-100">
            <option value="user" @selected(old('role', $user?->role ?? 'user') === 'user')>User (Pelanggan)</option>
            <option value="admin" @selected(old('role', $user?->role ?? 'user') === 'admin')>Admin</option>
        </select>
        @if ($isSelf)
            <input type="hidden" name="role" value="{{ $user->role }}">
            <p class="text-[11px] text-zinc-500 mt-1">Role akun yang sedang login tidak dapat diubah.</p>
        @endif
    </div>
</div>

<div class="grid sm:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">
            Kata Sandi {{ $user ? '(Kosongkan jika tidak diubah)' : '' }}
        </label>
        <input type="password" name="password" {{ $user ? '' : 'required' }} placeholder="Min. 8 karakter"
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
    <div>
        <label class="block text-sm font-semibold text-zinc-800 mb-1.5">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" {{ $user ? '' : 'required' }} placeholder="Ulangi kata sandi"
            class="w-full px-3.5 py-2.5 rounded-xl border border-zinc-300 text-sm">
    </div>
</div>

<div class="pt-1">
    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-zinc-700 cursor-pointer">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', $user ? $user->is_active : true))
            @disabled($isSelf)
            class="rounded border-zinc-300 text-amber-600">
        <span>Akun Aktif (dapat login ke sistem)</span>
    </label>
    @if ($isSelf)
        <input type="hidden" name="is_active" value="1">
    @endif
</div>
