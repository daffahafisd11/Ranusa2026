@if (session('success'))
    <div class="mb-6 rounded-xl border border-olive/30 bg-olive-soft px-4 py-3 text-sm text-ink flex items-start gap-3" role="status">
        <i data-lucide="check-circle-2" class="w-5 h-5 text-olive shrink-0 mt-0.5"></i>
        <p class="font-medium">{{ session('success') }}</p>
    </div>
@endif

@if (session('status'))
    <div class="mb-6 rounded-xl border border-olive/30 bg-olive-soft px-4 py-3 text-sm text-ink flex items-start gap-3" role="status">
        <i data-lucide="info" class="w-5 h-5 text-olive shrink-0 mt-0.5"></i>
        <p class="font-medium">{{ session('status') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900 flex items-start gap-3" role="alert">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 shrink-0 mt-0.5"></i>
        <p class="font-medium">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
        <p class="font-semibold mb-1">Periksa kembali data yang Anda kirimkan:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
