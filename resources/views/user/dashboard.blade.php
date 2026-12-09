@extends('layouts.dashboard')

@section('title', 'Dashboard Penjelajah | RANUSA')
@section('page_title', 'Dashboard Penjelajah')
@section('page_subtitle', 'Pantau tempat tersimpan, riwayat ulasan, dan kontribusi potensi daerah Anda.')

@section('header_actions')
    <a href="{{ route('user.submissions.create') }}" class="btn-primary text-sm">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Ajukan Potensi Lokal
    </a>
@endsection

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Tempat Tersimpan</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ $counts['bookmarks'] }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Ulasan Ditulis</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ $counts['reviews'] }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Total Pengajuan</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ $counts['submissions'] }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pengajuan Disetujui</p>
            <p class="font-display text-3xl font-bold text-olive mt-2">{{ $counts['approved_submissions'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-7 heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold text-ink">Tempat Tersimpan Terbaru</h2>
                <a href="{{ route('user.bookmarks.index') }}" class="text-xs font-semibold text-olive hover:text-gold">Lihat Semua</a>
            </div>

            @if($bookmarks->isEmpty())
                <div class="py-8 text-center text-sm text-muted space-y-2">
                    <p>Anda belum menyimpan destinasi atau UMKM favorit.</p>
                    <a href="{{ route('explore.index') }}" class="btn-outline text-xs py-2 px-4">Jelajahi Direktori</a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($bookmarks as $business)
                        <x-business-card :business="$business" />
                    @endforeach
                </div>
            @endif
        </section>

        <section class="lg:col-span-5 heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold text-ink">Status Pengajuan Anda</h2>
                <a href="{{ route('user.submissions.index') }}" class="text-xs font-semibold text-olive hover:text-gold">Kelola</a>
            </div>

            @if($submissions->isEmpty())
                <div class="py-8 text-center text-sm text-muted space-y-2">
                    <p>Belum ada pengajuan potensi lokal yang dikirim.</p>
                    <a href="{{ route('user.submissions.create') }}" class="btn-primary text-xs py-2 px-4">Kirim Pengajuan Pertama</a>
                </div>
            @else
                <div class="divide-y divide-border">
                    @foreach($submissions as $sub)
                        <a href="{{ route('user.submissions.show', $sub) }}" class="py-3 block hover:bg-cream-soft px-2 rounded-lg transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-semibold text-sm text-ink truncate">{{ $sub->title }}</p>
                                <span class="px-2 py-0.5 rounded bg-cream text-[11px] font-semibold text-olive shrink-0">{{ $sub->statusLabel() }}</span>
                            </div>
                            <p class="text-xs text-muted mt-0.5">{{ $sub->region?->name }} &bull; {{ $sub->created_at->translatedFormat('d M Y') }}</p>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
