@extends('layouts.dashboard')

@section('title', 'Moderasi Ulasan | Admin RANUSA')
@section('page_title', 'Moderasi Ulasan Pengunjung')
@section('page_subtitle', 'Jaga kualitas diskusi dengan menyembunyikan atau menandai ulasan yang melanggar aturan.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="heritage-card p-4 flex gap-3 items-center">
        <select name="status" class="input-heritage max-w-xs">
            <option value="">Semua Status</option>
            <option value="published" @selected($status === 'published')>Published</option>
            <option value="flagged" @selected($status === 'flagged')>Flagged</option>
            <option value="hidden" @selected($status === 'hidden')>Hidden</option>
        </select>
        <button type="submit" class="btn-primary text-sm">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($reviews as $review)
            <article class="heritage-card p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-ink">{{ $review->user?->name }} pada <span class="text-olive">{{ $review->business?->name }}</span></p>
                        <p class="text-xs text-muted">Rating {{ $review->rating }}/5 &bull; {{ $review->created_at->translatedFormat('d M Y') }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-cream text-xs font-bold uppercase">{{ $review->status }}</span>
                </div>
                <p class="text-sm text-ink">{{ $review->comment }}</p>

                <form method="POST" action="{{ route('admin.reviews.moderate', $review) }}" class="pt-3 border-t border-border flex flex-wrap gap-3 items-center">
                    @csrf
                    <select name="status" class="px-3 py-2 rounded-lg border border-border text-xs bg-white">
                        <option value="published" @selected($review->status === 'published')>Published</option>
                        <option value="flagged" @selected($review->status === 'flagged')>Flagged</option>
                        <option value="hidden" @selected($review->status === 'hidden')>Hidden</option>
                    </select>
                    <input type="text" name="moderation_note" value="{{ $review->moderation_note }}" placeholder="Catatan moderasi (opsional)" class="flex-1 min-w-[200px] px-3 py-2 rounded-lg border border-border text-xs">
                    <button type="submit" class="btn-outline text-xs py-2">Simpan Moderasi</button>
                </form>
            </article>
        @empty
            <div class="heritage-card p-10 text-center text-sm text-muted">Belum ada ulasan.</div>
        @endforelse
    </div>
    <div>{{ $reviews->links() }}</div>
</div>
@endsection
