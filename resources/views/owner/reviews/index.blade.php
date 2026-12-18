@extends('layouts.dashboard')

@section('title', 'Ulasan & Balasan | RANUSA')
@section('page_title', 'Ulasan Pengunjung')
@section('page_subtitle', 'Berikan tanggapan profesional terhadap ulasan pelanggan pada usaha Anda.')

@section('content')
@if($reviews->isEmpty())
    <div class="heritage-card p-12 text-center space-y-2">
        <h2 class="font-display text-xl font-bold text-ink">Belum Ada Ulasan Masuk</h2>
        <p class="text-sm text-muted">Ulasan dari pengunjung usaha Anda akan muncul di sini.</p>
    </div>
@else
    <div class="space-y-4">
        @foreach($reviews as $review)
            <article class="heritage-card p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-semibold text-olive">{{ $review->business?->name ?? 'Usaha telah dihapus' }}</p>
                        <p class="font-semibold text-ink">{{ $review->user?->name ?? 'Pengunjung' }} &bull; <span class="text-gold">{{ $review->rating }}/5</span></p>
                    </div>
                    <span class="text-xs text-muted">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                </div>

                @if($review->title)
                    <p class="font-semibold text-sm text-ink">{{ $review->title }}</p>
                @endif
                <p class="text-sm text-ink/90">{{ $review->comment }}</p>

                <form method="POST" action="{{ route('owner.reviews.reply', $review) }}" class="pt-3 border-t border-border space-y-2.5">
                    @csrf
                    <label class="block text-xs font-semibold text-ink">
                        {{ $review->reply ? 'Perbarui Balasan Anda' : 'Tulis Balasan Pemilik Usaha' }}
                    </label>
                    <textarea name="reply" rows="2" required placeholder="Terima kasih telah berkunjung..." class="input-heritage text-sm">{{ old('reply', $review->reply?->reply) }}</textarea>
                    <button type="submit" class="btn-primary text-xs py-2 px-4">
                        {{ $review->reply ? 'Simpan Perubahan Balasan' : 'Kirim Balasan' }}
                    </button>
                </form>
            </article>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
@endif
@endsection
