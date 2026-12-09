@extends('layouts.app')

@section('title', 'RANUSA | Menemukan Potensi Daerah & Warisan Nusantara')

@section('content')
<div id="landing-scroll-root" class="relative overflow-x-clip">
    {{-- Floating Scroll-Following Silk Ribbon Backdrop (Always Behind Interactive Elements) --}}
    <div id="landing-ribbon-layer" aria-hidden="true" class="pointer-events-none absolute inset-0 z-0 overflow-hidden">
        <svg id="landing-scroll-ribbon" class="w-full h-full will-change-transform" viewBox="0 0 1440 2400" preserveAspectRatio="none" fill="none">
            <defs>
                <linearGradient id="ranusa-ribbon-gold" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#B47A45" stop-opacity="0.24"/>
                    <stop offset="50%" stop-color="#D4A574" stop-opacity="0.18"/>
                    <stop offset="100%" stop-color="#596747" stop-opacity="0.18"/>
                </linearGradient>
                <linearGradient id="ranusa-ribbon-olive" x1="100%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#596747" stop-opacity="0.16"/>
                    <stop offset="100%" stop-color="#B47A45" stop-opacity="0.12"/>
                </linearGradient>
            </defs>
            <path id="ribbon-path-primary"
                  d="M 1340 80 C 1430 340, 120 520, 110 860 C 100 1180, 1340 1260, 1320 1620 C 1300 1960, 130 2020, 220 2360"
                  stroke="url(#ranusa-ribbon-gold)"
                  stroke-width="20"
                  stroke-linecap="round" />
            <path id="ribbon-path-secondary"
                  d="M 1290 110 C 1380 380, 170 560, 150 890 C 140 1210, 1290 1300, 1270 1660 C 1250 1990, 170 2060, 260 2380"
                  stroke="url(#ranusa-ribbon-olive)"
                  stroke-width="6"
                  stroke-linecap="round" />
        </svg>
    </div>

{{-- 1. Hero Section + Search Bar (Full 1 Screen, Clean Kopi-Kenangan-style Open Canvas) --}}
<section id="hero-section" class="relative z-10 bg-transparent text-ink min-h-[calc(100svh-4.5rem)] flex flex-col justify-center border-b border-border overflow-hidden">
    <div id="hero-mouse-aura" aria-hidden="true" class="pointer-events-none hidden md:block absolute -top-40 -left-40 w-[34rem] h-[34rem] rounded-full opacity-0 transition-opacity duration-500" style="background: radial-gradient(circle, rgba(180,122,69,0.16) 0%, rgba(89,103,71,0.08) 45%, rgba(245,240,229,0) 72%);"></div>
    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
            <div class="lg:col-span-7 space-y-5 sm:space-y-6 order-2 lg:order-1">
                <h1 data-gsap="hero" class="font-display text-3xl sm:text-5xl lg:text-6xl font-bold leading-[1.12] text-ink">
                    {{ $settings['hero_title'] }}
                </h1>

                <p data-gsap="hero" class="text-sm sm:text-lg text-muted max-w-xl leading-relaxed">
                    {{ $settings['hero_subtitle'] }}
                </p>

                <form data-gsap="hero" action="{{ route('explore.index') }}" method="GET" class="pt-1">
                    <div class="bg-white border border-border rounded-xl p-1.5 sm:p-2 flex flex-col sm:flex-row gap-2 max-w-xl shadow-sm">
                        <div class="flex-1 flex items-center gap-2.5 px-3">
                            <i data-lucide="search" class="w-5 h-5 text-muted shrink-0"></i>
                            <input
                                type="text"
                                name="q"
                                placeholder="Cari gudeg, batik, desa wisata, atau daerah..."
                                class="w-full py-2.5 text-sm text-ink bg-transparent focus:outline-none placeholder:text-muted"
                            >
                        </div>
                        <button type="submit" class="btn-primary shrink-0 px-6">
                            Cari Potensi
                        </button>
                    </div>
                </form>

                <div data-gsap="hero" class="pt-3 grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6 max-w-xl border-t border-border">
                    <div>
                        <p class="font-display text-2xl sm:text-3xl font-bold text-ink" data-counter="{{ $stats['businesses'] }}">{{ $stats['businesses'] }}</p>
                        <p class="text-xs text-muted mt-0.5">Usaha Terkurasi</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl sm:text-3xl font-bold text-ink" data-counter="{{ $stats['regions'] }}">{{ $stats['regions'] }}</p>
                        <p class="text-xs text-muted mt-0.5">Wilayah Daerah</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl sm:text-3xl font-bold text-ink" data-counter="{{ $stats['hidden_gems'] }}">{{ $stats['hidden_gems'] }}</p>
                        <p class="text-xs text-muted mt-0.5">Hidden Gems</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl sm:text-3xl font-bold text-ink" data-counter="{{ $stats['reviews'] }}">{{ $stats['reviews'] }}</p>
                        <p class="text-xs text-muted mt-0.5">Ulasan Nyata</p>
                    </div>
                </div>
            </div>

            <div data-gsap="hero" class="lg:col-span-5 flex flex-col items-center justify-center order-1 lg:order-2">
                <div id="hero-globe-scroll" class="w-full flex flex-col items-center justify-center will-change-transform">
                    <div class="w-full flex items-center justify-center">
                        <canvas id="ranusa-hero-globe" aria-hidden="true" class="block"></canvas>
                    </div>
                    <div class="mt-2 flex items-center gap-3 text-xs text-muted">
                        <span>Peta koordinat terverifikasi</span>
                        <span aria-hidden="true">&bull;</span>
                        <a href="{{ route('map.index') }}" class="font-semibold text-olive hover:text-gold transition-colors">Buka Peta Interaktif</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <a href="#eksplorasi-mulai" id="hero-scroll-cue" class="hidden sm:inline-flex items-center gap-2 mx-auto pb-5 text-xs font-semibold text-muted hover:text-olive transition-colors">
        <span>Gulir ke bawah untuk menjelajah</span>
        <i data-lucide="arrow-down" class="w-3.5 h-3.5 text-gold"></i>
    </a>
</section>

<div id="eksplorasi-mulai"></div>

{{-- 2. Homepage Spotlight (Paid Sponsored Promotions, clearly labeled) --}}
@if($spotlightPromotions->isNotEmpty())
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14" data-gsap="reveal">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Homepage Spotlight</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Promosi Pilihan Daerah</h2>
        </div>
        <span class="text-xs text-muted">Konten promosi berbayar ditandai dengan label Sponsored.</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6" data-gsap="stagger">
        @foreach($spotlightPromotions as $promo)
            <article data-stagger-item data-tilt-card class="bg-white border border-gold/40 rounded-2xl overflow-hidden grid grid-cols-1 sm:grid-cols-12 will-change-transform">
                <a href="{{ route('businesses.show', $promo->business->slug) }}" class="sm:col-span-5 relative min-h-[200px] bg-cream-soft">
                    <img src="{{ $promo->business->coverImageUrl() }}" alt="{{ $promo->business->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md bg-gold text-white text-[11px] font-semibold">
                        {{ $promo->promo_badge ?: 'Sponsored' }}
                    </span>
                </a>
                <div class="sm:col-span-7 p-6 flex flex-col justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs text-muted">
                            <span>{{ $promo->business->region?->name }}</span>
                            <span>Berlaku hingga {{ $promo->ends_at?->translatedFormat('d M Y') }}</span>
                        </div>
                        <h3 class="font-display text-xl font-bold text-ink">
                            <a href="{{ route('businesses.show', $promo->business->slug) }}" class="hover:text-olive">
                                {{ $promo->business->name }}
                            </a>
                        </h3>
                        @if($promo->discount_text)
                            <p class="inline-block px-2.5 py-1 rounded-md bg-gold-soft text-gold-dark text-xs font-semibold">
                                {{ $promo->discount_text }}
                            </p>
                        @endif
                        <p class="text-sm text-muted line-clamp-2">{{ $promo->promo_description ?: $promo->business->short_description }}</p>
                    </div>
                    <div class="flex items-center justify-between pt-3 border-t border-border">
                        <span class="text-xs font-medium text-olive">{{ $promo->title ?: 'Kampanye Promosi Aktif' }}</span>
                        <a href="{{ route('businesses.show', $promo->business->slug) }}" class="text-sm font-semibold text-ink hover:text-gold">Kunjungi Profil</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- 3. Explore Categories --}}
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16" data-gsap="reveal">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-olive">Kategori Kurasi</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Telusuri Berdasarkan Ragam Potensi</h2>
        </div>
        <a href="{{ route('explore.index') }}" class="text-sm font-semibold text-olive hover:text-gold">Lihat semua kategori</a>
    </div>

    @if($categories->isEmpty())
        <div class="heritage-card p-8 text-center text-sm text-muted">
            Belum ada kategori aktif yang dipublikasikan.
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4" data-gsap="stagger">
            @foreach($categories as $category)
                <a href="{{ route('explore.index', ['category' => $category->slug]) }}" data-stagger-item data-tilt-card class="heritage-card p-5 flex flex-col justify-between gap-4 group will-change-transform">
                    <div class="w-10 h-10 rounded-lg bg-olive-soft text-olive flex items-center justify-center group-hover:bg-olive group-hover:text-white transition-colors">
                        <i data-lucide="{{ $category->icon ?: 'compass' }}" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-display text-base font-semibold text-ink group-hover:text-olive">{{ $category->name }}</h3>
                        <p class="text-xs text-muted mt-1">{{ $category->businesses_count }} terdaftar</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

{{-- 4. Featured Local Businesses (Swiper + Cards) --}}
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16" data-gsap="reveal">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-olive">Pilihan Kurator</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Usaha & Destinasi Unggulan</h2>
        </div>
        <a href="{{ route('explore.index', ['sort' => 'popular']) }}" class="text-sm font-semibold text-olive hover:text-gold">Jelajahi semua</a>
    </div>

    @if($featuredBusinesses->isEmpty())
        <div class="heritage-card p-10 text-center space-y-2">
            <p class="font-display text-lg font-semibold text-ink">Belum ada usaha unggulan saat ini</p>
            <p class="text-sm text-muted">Daftarkan UMKM atau destinasi lokal Anda untuk mulai tampil di RANUSA.</p>
        </div>
    @else
        <div class="swiper pb-12" data-swiper="featured">
            <div class="swiper-wrapper">
                @foreach($featuredBusinesses as $business)
                    <div class="swiper-slide h-auto">
                        <x-business-card :business="$business" />
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    @endif
</section>

{{-- 5. Popular Destinations / Regions --}}
<section class="relative z-10 bg-white/95 border-y border-border mt-16 py-16" data-gsap="reveal">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-semibold uppercase tracking-widest text-olive">Wilayah Nusantara</span>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Destinasi Daerah Populer</h2>
            </div>
            <a href="{{ route('map.index') }}" class="text-sm font-semibold text-olive hover:text-gold">Lihat di Peta Interaktif</a>
        </div>

        @if($popularRegions->isEmpty())
            <p class="text-sm text-muted">Data wilayah belum tersedia.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6" data-gsap="stagger">
                @foreach($popularRegions as $region)
                    <a href="{{ route('explore.index', ['region' => $region->slug]) }}" data-stagger-item data-tilt-card class="group relative rounded-2xl overflow-hidden border border-border bg-cream-soft flex items-center gap-4 p-4 hover:border-olive transition-colors will-change-transform">
                        <img src="{{ $region->imageUrl() }}" alt="{{ $region->name }}" class="w-24 h-24 rounded-xl object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gold">{{ $region->province }}</p>
                            <h3 class="font-display text-xl font-bold text-ink group-hover:text-olive truncate">{{ $region->name }}</h3>
                            <p class="text-xs text-muted mt-1 line-clamp-2">{{ $region->description }}</p>
                            <p class="text-xs font-semibold text-olive mt-2">{{ $region->businesses_count }} potensi lokal</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 6. Hidden Gems Editorial Section --}}
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16" data-scroll-scale>
    <div class="bg-ink text-cream rounded-2xl p-8 sm:p-12">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="text-xs font-semibold uppercase tracking-widest text-gold">Koleksi Khusus</span>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-cream">Hidden Gems Indonesia</h2>
                <p class="text-sm text-cream/80 leading-relaxed">
                    Sudut tersembunyi, kedai tradisi, air terjun desa, dan sanggar perajin yang dikurasi langsung bersama komunitas penjelajah daerah.
                </p>
            </div>
            <a href="{{ route('hidden-gems.index') }}" class="btn-accent shrink-0">Buka Semua Hidden Gems</a>
        </div>

        @if($hiddenGems->isEmpty())
            <p class="text-sm text-cream/75">Belum ada Hidden Gems terverifikasi yang dipublikasikan.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($hiddenGems as $gem)
                    <a href="{{ route('businesses.show', $gem->slug) }}" class="group rounded-xl overflow-hidden bg-white/5 border border-white/15 hover:border-gold transition-colors flex flex-col">
                        <div class="aspect-[4/3] overflow-hidden bg-ink">
                            <img src="{{ $gem->coverImageUrl() }}" alt="{{ $gem->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-4 space-y-1.5 flex-1">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-gold">{{ $gem->region?->name }}</p>
                            <h3 class="font-display text-base font-semibold text-cream group-hover:text-gold line-clamp-2">{{ $gem->name }}</h3>
                            <p class="text-xs text-cream/70 line-clamp-2">{{ $gem->short_description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 7. Local Stories --}}
@if($localStories->isNotEmpty())
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16" data-gsap="reveal">
    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-widest text-olive">Kisah Pelaku Daerah</span>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">Cerita di Balik Karya Lokal</h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-gsap="stagger">
        @foreach($localStories->take(3) as $story)
            <article data-stagger-item data-tilt-card class="heritage-card p-6 flex flex-col justify-between gap-4 will-change-transform">
                <div class="space-y-3">
                    <span class="inline-block px-2.5 py-1 rounded-md bg-cream text-olive text-xs font-semibold">
                        {{ $story->region?->name }}
                    </span>
                    <h3 class="font-display text-xl font-bold text-ink">{{ $story->name }}</h3>
                    <p class="text-sm text-muted leading-relaxed line-clamp-4">
                        "{{ \Illuminate\Support\Str::limit($story->local_story, 210) }}"
                    </p>
                </div>
                <a href="{{ route('businesses.show', $story->slug) }}" class="text-sm font-semibold text-olive hover:text-gold pt-3 border-t border-border">
                    Baca profil lengkap
                </a>
            </article>
        @endforeach
    </div>
</section>
@endif

{{-- 8. Owner Call to Action --}}
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16" data-gsap="reveal">
    <div class="rounded-2xl border border-border bg-white p-8 sm:p-12 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8">
        <div class="space-y-3 max-w-2xl">
            <span class="text-xs font-semibold uppercase tracking-widest text-gold">Untuk Pelaku UMKM & Pengelola Wisata</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink">
                Daftarkan Usaha Lokal Anda ke Peta Digital RANUSA
            </h2>
            <p class="text-sm sm:text-base text-muted leading-relaxed">
                Paket dasar Gratis Selamanya mencakup profil usaha, jam operasional, galeri hingga 5 foto, 10 produk, ulasan pengunjung, serta tautan WhatsApp langsung.
            </p>
        </div>
        <div class="flex flex-wrap gap-3 shrink-0">
            @auth
                @if(auth()->user()->isOwner())
                    <a href="{{ route('owner.businesses.create') }}" class="btn-primary">Tambah Usaha Sekarang</a>
                @elseif(auth()->user()->isUser())
                    <a href="{{ route('user.submissions.create') }}" class="btn-primary">Ajukan Potensi Daerah</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="btn-primary">Buka Panel Kurasi</a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn-primary">Daftar Sebagai Pemilik Usaha</a>
                <a href="{{ route('explore.index') }}" class="btn-outline">Lihat Direktori</a>
            @endauth
        </div>
    </div>
</section>
</div>
@endsection
