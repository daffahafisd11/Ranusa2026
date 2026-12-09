@extends('layouts.dashboard')

@section('title', 'Tinjau Bisnis | Admin RANUSA')
@section('page_title', $business->name)
@section('page_subtitle', 'Status saat ini: ' . $business->statusLabel() . ' | Pemilik: ' . ($business->owner?->name ?? '-'))

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 heritage-card p-6 space-y-5">
        <img src="{{ $business->coverImageUrl() }}" alt="{{ $business->name }}" class="w-full h-60 object-cover rounded-xl border border-border">
        <div class="space-y-2">
            <p class="text-xs text-muted">{{ $business->category?->name }} &bull; {{ $business->region?->name }}, {{ $business->region?->province }}</p>
            <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $business->description }}</p>
        </div>
        <div class="text-sm space-y-1 pt-3 border-t border-border">
            <p><strong>Alamat:</strong> {{ $business->address }}</p>
            <p><strong>WhatsApp:</strong> {{ $business->whatsapp ?: '-' }}</p>
            <p><strong>Koordinat:</strong> {{ $business->latitude ?: '-' }}, {{ $business->longitude ?: '-' }}</p>
            <p><strong>Produk:</strong> {{ $business->products->count() }} item &bull; <strong>Foto:</strong> {{ $business->photos->count() }} file</p>
        </div>
    </div>

    <aside class="lg:col-span-5 space-y-5">
        <section class="heritage-card p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-ink">Keputusan Kurasi Admin</h2>

            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.businesses.verify', $business) }}">
                    @csrf
                    <input type="hidden" name="action" value="approve">
                    <button type="submit" class="btn-primary text-xs py-2">Setujui & Publikasikan</button>
                </form>

                <form method="POST" action="{{ route('admin.businesses.verify', $business) }}">
                    @csrf
                    <input type="hidden" name="action" value="toggle_featured">
                    <button type="submit" class="btn-outline text-xs py-2">
                        {{ $business->is_featured ? 'Lepas Unggulan' : 'Jadikan Unggulan' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.businesses.verify', $business) }}">
                    @csrf
                    <input type="hidden" name="action" value="toggle_active">
                    <button type="submit" class="btn-outline text-xs py-2">
                        {{ $business->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                </form>
            </div>

            <form method="POST" action="{{ route('admin.businesses.verify', $business) }}" class="pt-4 border-t border-border space-y-3">
                @csrf
                <label class="block text-xs font-semibold text-ink">Tolak atau Minta Revisi (Wajib sertakan catatan)</label>
                <textarea name="rejection_reason" rows="3" required placeholder="Tuliskan alasan penolakan atau poin revisi..." class="input-heritage text-sm">{{ $business->rejection_reason }}</textarea>
                <div class="flex gap-2">
                    <button type="submit" name="action" value="revision_required" class="btn-outline text-xs py-2">Minta Revisi</button>
                    <button type="submit" name="action" value="reject" class="px-4 py-2 rounded-lg bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Tolak Bisnis</button>
                </div>
            </form>

            @if($business->status === \App\Models\Business::STATUS_DELETION_REQUESTED)
                <form method="POST" action="{{ route('admin.businesses.verify', $business) }}" class="pt-4 border-t border-border" data-confirm="Setujui penghapusan bisnis {{ $business->name }}?">
                    @csrf
                    <input type="hidden" name="action" value="approve_delete">
                    <button type="submit" class="w-full py-2.5 rounded-lg bg-red-700 text-white text-xs font-bold">Setujui Permintaan Hapus Permanen</button>
                </form>
            @endif
        </section>
    </aside>
</div>
@endsection
