@if (session('success'))
    <div data-auto-dismiss class="mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-sm transition-opacity duration-300">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5"></i>
        <div class="flex-1 font-medium">{{ session('success') }}</div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif

@if (session('error'))
    <div data-auto-dismiss class="mb-4 flex items-start gap-3 rounded-xl border border-amber-300 bg-amber-100 px-4 py-3 text-sm text-amber-800 shadow-sm transition-opacity duration-300">
        <i data-lucide="alert-circle" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
        <div class="flex-1 font-medium">{{ session('error') }}</div>
        <button type="button" onclick="this.parentElement.remove()" class="text-amber-600 hover:text-amber-800">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-xl border border-amber-300 bg-amber-100 px-4 py-3 text-sm text-amber-800 shadow-sm">
        <div class="flex items-center gap-2 font-semibold mb-1">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600"></i>
            <span>Terjadi kesalahan input:</span>
        </div>
        <ul class="list-disc list-inside space-y-0.5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
