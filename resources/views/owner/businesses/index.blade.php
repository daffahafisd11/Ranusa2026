@extends('layouts.dashboard')

@section('title', 'Usaha Saya | RANUSA')
@section('page_title', 'Daftar Usaha Saya')
@section('page_subtitle', 'Kelola profil UMKM, destinasi wisata, galeri foto, produk, dan status verifikasi.')

@section('header_actions')
    <a href="{{ route('owner.businesses.create') }}" class="btn-primary text-sm">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Usaha Baru
    </a>
@endsection

@section('content')
@if($businesses->isEmpty())
    <div class="heritage-card p-12 text-center space-y-3">
        <h2 class="font-display text-xl font-bold text-ink">Belum Ada Usaha Terdaftar</h2>
        <p class="text-sm text-muted max-w-md mx-auto">Mulai daftarkan UMKM, kuliner tradisional, atau destinasi lokal Anda. Paket dasar gratis selamanya.</p>
        <a href="{{ route('owner.businesses.create') }}" class="btn-primary text-sm">Daftarkan Usaha Pertama</a>
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($businesses as $business)
            <article class="heritage-card overflow-hidden flex flex-col">
                <div class="p-5 flex gap-4 items-start">
                    <img src="{{ $business->coverImageUrl() }}" alt="{{ $business->name }}" class="w-24 h-24 rounded-xl object-cover shrink-0 border border-border">
                    <div class="min-w-0 flex-1 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded bg-olive-soft text-olive text-[11px] font-semibold">{{ $business->statusLabel() }}</span>
                            @if($business->hasActivePromotion())
                                <span class="px-2.5 py-0.5 rounded bg-gold text-white text-[11px] font-semibold">Promosi Aktif</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded bg-cream text-muted text-[11px] font-semibold">Free Owner</span>
                            @endif
                        </div>
                        <h2 class="font-display text-xl font-bold text-ink truncate">{{ $business->name }}</h2>
                        <p class="text-xs text-muted">{{ $business->category?->name }} &bull; {{ $business->region?->name }}</p>
                        <p class="text-xs text-muted">
                            Foto: {{ $business->photos_count }}/{{ $business->maxPhotosLimit() }} &bull;
                            Produk: {{ $business->products_count }}/{{ $business->maxProductsLimit() }} &bull;
                            Ulasan: {{ $business->reviews_count }}
                        </p>
                    </div>
                </div>

                @if($business->rejection_reason)
                    <div class="mx-5 mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-900">
                        <strong>Catatan Admin:</strong> {{ $business->rejection_reason }}
                    </div>
                @endif

                <div class="mt-auto px-5 py-3.5 bg-cream-soft border-t border-border flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('owner.businesses.edit', $business) }}" class="btn-primary text-xs py-2 px-3.5">Kelola & Media</a>
                        @if($business->status === \App\Models\Business::STATUS_APPROVED)
                            <a href="{{ route('businesses.show', $business->slug) }}" target="_blank" class="btn-outline text-xs py-2 px-3">Lihat Publik</a>
                        @endif
                    </div>

                    @if($business->status !== \App\Models\Business::STATUS_DELETION_REQUESTED)
                        <form method="POST" action="{{ route('owner.businesses.request-deletion', $business) }}" data-confirm="Ajukan penghapusan usaha {{ $business->name }} kepada Admin?">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-red-700 hover:underline px-2 py-1">Ajukan Hapus</button>
                        </form>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $businesses->links() }}
    </div>
@endif
@endsection
