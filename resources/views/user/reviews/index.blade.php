@extends('layouts.dashboard')

@section('title', 'Riwayat Ulasan | RANUSA')
@section('page_title', 'Riwayat Ulasan Saya')
@section('page_subtitle', 'Kelola seluruh ulasan dan penilaian yang pernah Anda berikan.')

@section('content')
@if($reviews->isEmpty())
    <div class="heritage-card p-12 text-center space-y-3">
        <h2 class="font-display text-xl font-bold text-ink">Belum Ada Ulasan</h2>
        <p class="text-sm text-muted">Bagikan pengalaman Anda mengunjungi UMKM atau wisata daerah untuk membantu penjelajah lain.</p>
        <a href="{{ route('explore.index') }}" class="btn-primary text-sm">Cari Tempat untuk Diulas</a>
    </div>
@else
    <div class="space-y-4">
        @foreach($reviews as $review)
            <article class="heritage-card p-6 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        @if($review->business && ! $review->business->trashed())
                            <a href="{{ route('businesses.show', $review->business->slug) }}" class="font-display text-lg font-bold text-ink hover:text-olive">
                                {{ $review->business->name }}
                            </a>
                            <p class="text-xs text-muted">{{ $review->business->region?->name }} &bull; {{ $review->created_at->translatedFormat('d M Y') }}</p>
                        @else
                            <span class="font-display text-lg font-bold text-muted">
                                {{ $review->business?->name ?? 'Usaha Telah Dihapus' }}
                            </span>
                            <p class="text-xs text-muted">Usaha telah dihapus &bull; {{ $review->created_at->translatedFormat('d M Y') }}</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 rounded-md bg-cream text-xs font-bold text-ink">{{ $review->rating }}/5 Bintang</span>
                        <span class="px-2.5 py-1 rounded-md bg-olive-soft text-olive text-xs font-semibold uppercase">{{ $review->status }}</span>
                    </div>
                </div>

                @if($review->title)
                    <p class="font-semibold text-sm text-ink">{{ $review->title }}</p>
                @endif
                <p class="text-sm text-ink/90 leading-relaxed">{{ $review->comment }}</p>

                @if($review->reply)
                    <div class="pl-4 border-l-2 border-olive bg-cream-soft rounded-r-lg p-3 text-sm">
                        <p class="text-xs font-semibold text-olive mb-1">Balasan Pemilik Usaha:</p>
                        <p class="text-ink/85">{{ $review->reply->reply }}</p>
                    </div>
                @endif

                <div class="pt-2 flex items-center justify-end gap-3">
                    @if($review->business && ! $review->business->trashed())
                        <a href="{{ route('businesses.show', $review->business->slug) }}#ulasan" class="text-xs font-semibold text-olive hover:underline">Edit di Halaman Usaha</a>
                    @endif
                    <form method="POST" action="{{ route('reviews.destroy', $review) }}" data-confirm="Hapus ulasan ini secara permanen?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
@endif
@endsection
