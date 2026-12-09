@extends('layouts.dashboard')

@section('title', 'Tempat Tersimpan | RANUSA')
@section('page_title', 'Tempat Tersimpan')
@section('page_subtitle', 'Daftar UMKM, kuliner, dan destinasi wisata yang Anda simpan.')

@section('content')
@if($bookmarks->isEmpty())
    <div class="heritage-card p-12 text-center space-y-3">
        <i data-lucide="bookmark" class="w-10 h-10 text-muted mx-auto"></i>
        <h2 class="font-display text-xl font-bold text-ink">Daftar Bookmark Masih Kosong</h2>
        <p class="text-sm text-muted">Simpan usaha atau destinasi menarik saat menjelajahi RANUSA agar mudah diakses kembali.</p>
        <a href="{{ route('explore.index') }}" class="btn-primary text-sm">Jelajahi Sekarang</a>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($bookmarks as $business)
            <div class="space-y-2">
                <x-business-card :business="$business" />
                <form method="POST" action="{{ route('businesses.bookmark.toggle', $business->slug) }}">
                    @csrf
                    <button type="submit" class="w-full py-2 text-xs font-semibold text-red-700 bg-white border border-border rounded-lg hover:bg-red-50">
                        Hapus dari Bookmark
                    </button>
                </form>
            </div>
        @endforeach
    </div>
    <div class="mt-6">
        {{ $bookmarks->links() }}
    </div>
@endif
@endsection
