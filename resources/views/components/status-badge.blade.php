@props(['status', 'type' => 'order'])

@php
    $map = [
        'menunggu_pembayaran' => ['Menunggu Pembayaran', 'bg-amber-100 text-amber-800 border-amber-200'],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-sky-100 text-sky-800 border-sky-200'],
        'diproses' => ['Diproses', 'bg-indigo-100 text-indigo-800 border-indigo-200'],
        'dikemas' => ['Dikemas', 'bg-purple-100 text-purple-800 border-purple-200'],
        'dikirim' => ['Dikirim', 'bg-blue-100 text-blue-800 border-blue-200'],
        'selesai' => ['Selesai', 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'berhasil' => ['Berhasil', 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'dibatalkan' => ['Dibatalkan', 'bg-amber-200 text-amber-800 border-amber-300'],
        'ditolak' => ['Ditolak', 'bg-amber-200 text-amber-800 border-amber-300'],
        'kedaluwarsa' => ['Kedaluwarsa', 'bg-zinc-200 text-zinc-700 border-zinc-300'],
        'belum_dikirim' => ['Belum Dikirim', 'bg-zinc-100 text-zinc-700 border-zinc-300'],
        'active' => ['Aktif', 'bg-emerald-100 text-emerald-800 border-emerald-200'],
        'inactive' => ['Nonaktif', 'bg-zinc-200 text-zinc-700 border-zinc-300'],
        'archived' => ['Diarsipkan', 'bg-amber-100 text-amber-800 border-amber-200'],
    ];

    [$label, $classes] = $map[$status] ?? [ucfirst(str_replace('_', ' ', (string) $status)), 'bg-zinc-100 text-zinc-700 border-zinc-300'];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $classes }}">
    {{ $label }}
</span>
