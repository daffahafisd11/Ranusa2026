@extends('layouts.app')

@section('title', 'Hidden Gems Indonesia | RANUSA')

@section('content')
<section class="bg-ink text-cream py-14 border-b border-white/10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <span class="inline-block px-3 py-1 rounded-md bg-gold text-white text-xs font-semibold uppercase tracking-wider">Kurasi Eksplorasi</span>
        <h1 class="font-display text-3xl sm:text-5xl font-bold text-cream">Hidden Gems Nusantara</h1>
        <p class="text-sm sm:text-base text-cream/80 max-w-2xl leading-relaxed">
            Destinasi alam tersembunyi, warung pusaka keluarga, dan ruang kreatif daerah yang jarang tersentuh arus wisata massal.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <form method="GET" action="{{ route('hidden-gems.index') }}" class="heritage-card p-4 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
        <select name="region" class="input-heritage">
            <option value="">Semua Wilayah</option>
            @foreach($regions as $reg)
                <option value="{{ $reg->slug }}" @selected($regionSlug === $reg->slug)>{{ $reg->name }}, {{ $reg->province }}</option>
            @endforeach
        </select>

        <select name="category" class="input-heritage">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-primary shrink-0">Filter Hidden Gems</button>
        @if($regionSlug || $categorySlug)
            <a href="{{ route('hidden-gems.index') }}" class="btn-outline shrink-0">Reset</a>
        @endif
    </form>

    @if($hiddenGems->isEmpty())
        <div class="heritage-card p-12 text-center space-y-3">
            <h2 class="font-display text-xl font-bold text-ink">Belum ada Hidden Gem pada filter ini</h2>
            <p class="text-sm text-muted">Anda dapat mengajukan potensi tersembunyi di daerah Anda melalui dashboard akun.</p>
            <a href="{{ route('hidden-gems.index') }}" class="btn-outline text-sm">Tampilkan Semua</a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($hiddenGems as $gem)
                <x-business-card :business="$gem" />
            @endforeach
        </div>
        <div>
            {{ $hiddenGems->links() }}
        </div>
    @endif
</div>
@endsection
