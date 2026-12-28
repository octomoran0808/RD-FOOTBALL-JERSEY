<div id="confirm-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4">
    <div class="bg-zinc-200 rounded-2xl max-w-md w-full p-6 shadow-2xl border border-zinc-300">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 rounded-full bg-amber-200 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-bold text-zinc-900">Konfirmasi Tindakan</h3>
                <p id="confirm-modal-message" class="mt-1 text-sm text-zinc-600">
                    Apakah Anda yakin ingin menghapus data ini?
                </p>
            </div>
        </div>
        <div class="mt-6 flex justify-end gap-3">
            <button type="button" id="confirm-modal-cancel" class="px-4 py-2 text-sm font-semibold text-zinc-700 bg-zinc-100 hover:bg-zinc-200 rounded-xl transition">
                Batal
            </button>
            <form id="confirm-modal-form" method="POST" action="">
                @csrf
                <input type="hidden" name="_method" id="confirm-modal-method" value="DELETE">
                <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl transition">
                    Ya, Lanjutkan
                </button>
            </form>
        </div>
    </div>
</div>
