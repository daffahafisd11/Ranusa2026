@extends('layouts.app')

@section('title', 'Jelajahi Potensi Daerah | RANUSA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-olive">Direktori Terverifikasi</span>
            <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink mt-1">Jelajahi Potensi Indonesia</h1>
            <p class="text-sm text-muted mt-1">Temukan UMKM lokal, kuliner tradisional, destinasi wisata, dan karya kreatif di berbagai daerah.</p>
        </div>
        <a href="{{ route('map.index', request()->query()) }}" class="btn-outline text-sm shrink-0">
            <i data-lucide="map" class="w-4 h-4 text-olive"></i>
            Lihat pada Peta Interaktif
        </a>
    </div>

    {{-- Filter & Search Bar --}}
    <form method="GET" action="{{ route('explore.index') }}" class="heritage-card p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="lg:col-span-2">
                <label for="q" class="sr-only">Kata kunci</label>
                <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha, produk, atau daerah..." class="input-heritage">
            </div>

            <div>
                <label for="category" class="sr-only">Kategori</label>
                <select id="category" name="category" class="input-heritage">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="region" class="sr-only">Wilayah</label>
                <select id="region" name="region" class="input-heritage">
                    <option value="">Semua Wilayah</option>
                    @foreach($regions as $reg)
                        <option value="{{ $reg->slug }}" @selected($regionSlug === $reg->slug)>{{ $reg->name }}, {{ $reg->province }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="type" class="sr-only">Jenis Usaha</label>
                <select id="type" name="type" class="input-heritage">
                    <option value="">Semua Jenis</option>
                    <option value="umkm" @selected($type === 'umkm')>UMKM Lokal</option>
                    <option value="culinary" @selected($type === 'culinary')>Kuliner Tradisional</option>
                    <option value="tourism" @selected($type === 'tourism')>Destinasi Wisata</option>
                    <option value="creative" @selected($type === 'creative')>Ekonomi Kreatif</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-border">
            <div class="flex flex-wrap items-center gap-2 text-sm">
                <label for="sort" class="text-muted font-medium">Urutkan:</label>
                <select id="sort" name="sort" class="px-3 py-2 rounded-lg border border-border bg-white text-sm text-ink">
                    <option value="latest" @selected($sort === 'latest')>Terbaru Disetujui</option>
                    <option value="popular" @selected($sort === 'popular')>Paling Populer</option>
                    <option value="rating" @selected($sort === 'rating')>Rating Tertinggi</option>
                </select>

                <div class="inline-flex rounded-lg border border-border overflow-hidden ml-2">
                    <button type="submit" name="view" value="grid" class="px-3 py-2 text-xs font-semibold {{ $viewMode === 'grid' ? 'bg-olive text-white' : 'bg-white text-ink' }}">Grid</button>
                    <button type="submit" name="view" value="list" class="px-3 py-2 text-xs font-semibold {{ $viewMode === 'list' ? 'bg-olive text-white' : 'bg-white text-ink' }}">List</button>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if($search || $categorySlug || $regionSlug || $type)
                    <a href="{{ route('explore.index') }}" class="btn-outline text-sm py-2">Reset Filter</a>
                @endif
                <button type="submit" class="btn-primary text-sm py-2">Terapkan Filter</button>
            </div>
        </div>
    </form>

    {{-- Sponsored Strip (Separated clearly from Organic Results) --}}
    @if($sponsoredBusinesses->isNotEmpty() && ! $search && ! $categorySlug && ! $regionSlug && ! $type)
        <section class="rounded-2xl border border-gold/40 bg-gold-soft/40 p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-gold text-white text-xs font-semibold">Sponsored</span>
                    <h2 class="font-display text-lg font-bold text-ink">Promosi Usaha Terkini</h2>
                </div>
                <span class="text-xs text-muted">Penempatan berbayar terpisah dari hasil organik</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($sponsoredBusinesses as $sponsored)
                    <x-business-card :business="$sponsored" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Organic Results --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between text-sm text-muted">
            <p>Menampilkan <span class="font-semibold text-ink">{{ $businesses->total() }}</span> hasil organik terverifikasi</p>
        </div>

        @if($businesses->isEmpty())
            <div class="heritage-card p-12 text-center space-y-3">
                <i data-lucide="search-x" class="w-10 h-10 text-muted mx-auto"></i>
                <h2 class="font-display text-xl font-bold text-ink">Tidak ada hasil yang cocok</h2>
                <p class="text-sm text-muted max-w-md mx-auto">Coba ubah kata kunci pencarian atau reset filter wilayah dan kategori.</p>
                <a href="{{ route('explore.index') }}" class="btn-outline text-sm">Reset Pencarian</a>
            </div>
        @elseif($viewMode === 'list')
            <div class="space-y-4">
                @foreach($businesses as $business)
                    <article class="heritage-card overflow-hidden grid grid-cols-1 md:grid-cols-12">
                        <a href="{{ route('businesses.show', $business->slug) }}" class="md:col-span-4 aspect-[16/10] md:aspect-auto bg-cream-soft relative">
                            <img src="{{ $business->coverImageUrl() }}" alt="{{ $business->name }}" class="w-full h-full object-cover">
                            @if($business->hasActivePromotion())
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-gold text-white text-[11px] font-semibold">Sponsored</span>
                            @endif
                        </a>
                        <div class="md:col-span-8 p-6 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2 text-xs text-muted">
                                    <span class="px-2 py-0.5 rounded bg-cream text-olive font-semibold">{{ $business->businessTypeLabel() }}</span>
                                    <span>{{ $business->category?->name }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $business->region?->name }}, {{ $business->region?->province }}</span>
                                </div>
                                <h2 class="font-display text-2xl font-bold text-ink">
                                    <a href="{{ route('businesses.show', $business->slug) }}" class="hover:text-olive">{{ $business->name }}</a>
                                </h2>
                                <p class="text-sm text-muted leading-relaxed">{{ $business->short_description ?: \Illuminate\Support\Str::limit($business->description, 180) }}</p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-border text-sm">
                                <div class="flex items-center gap-4 text-xs text-muted">
                                    <span>Rating: <strong class="text-ink">{{ number_format($business->rating_avg, 1) }}</strong> ({{ $business->reviews_count }})</span>
                                    <span>Dilihat: <strong class="text-ink">{{ number_format($business->views_count) }}</strong></span>
                                </div>
                                <a href="{{ route('businesses.show', $business->slug) }}" class="btn-primary text-xs py-2 px-4">Lihat Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($businesses as $business)
                    <x-business-card :business="$business" />
                @endforeach
            </div>
        @endif

        <div class="pt-4">
            {{ $businesses->links() }}
        </div>
    </section>
</div>
@endsection
