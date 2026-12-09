@extends('layouts.app')

@section('title', $business->name . ' | RANUSA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-muted flex flex-wrap items-center gap-2" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-olive">Beranda</a>
        <span>/</span>
        <a href="{{ route('explore.index') }}" class="hover:text-olive">Jelajahi</a>
        <span>/</span>
        <span class="text-ink font-medium">{{ $business->name }}</span>
    </nav>

    {{-- Top Showcase --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-4">
            <div class="aspect-[16/10] rounded-2xl overflow-hidden border border-border bg-cream-soft relative">
                <img src="{{ $business->coverImageUrl() }}" alt="{{ $business->name }}" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-md bg-ink/90 text-cream text-xs font-semibold">{{ $business->businessTypeLabel() }}</span>
                    @if($business->is_hidden_gem)
                        <span class="px-3 py-1 rounded-md bg-olive text-white text-xs font-semibold">Hidden Gem</span>
                    @endif
                    @if($business->hasActivePromotion())
                        <span class="px-3 py-1 rounded-md bg-gold text-white text-xs font-semibold">Sponsored</span>
                    @endif
                </div>
            </div>

            @if($business->photos->isNotEmpty())
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-3">
                    @foreach($business->photos as $photo)
                        <div class="aspect-square rounded-xl overflow-hidden border border-border bg-white">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption ?: $business->name }}" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-5">
            <div class="heritage-card p-6 space-y-5">
                <div class="space-y-2">
                    <div class="flex items-center justify-between gap-2 text-xs text-muted">
                        <span class="font-semibold text-olive">{{ $business->category?->name }}</span>
                        <span>{{ number_format($business->views_count) }} kunjungan profil</span>
                    </div>
                    <h1 class="font-display text-3xl font-bold text-ink leading-tight">{{ $business->name }}</h1>
                    <p class="text-sm text-muted flex items-start gap-2">
                        <i data-lucide="map-pin" class="w-4 h-4 text-olive shrink-0 mt-0.5"></i>
                        <span>{{ $business->address }} ({{ $business->region?->name }}, {{ $business->region?->province }})</span>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-4 py-3 border-y border-border text-sm">
                    <div class="flex items-center gap-1.5">
                        <i data-lucide="star" class="w-4 h-4 text-gold fill-gold"></i>
                        <span class="font-bold text-ink">{{ number_format($business->rating_avg, 1) }}</span>
                        <span class="text-muted">({{ $business->reviews_count }} ulasan)</span>
                    </div>
                    @if($business->price_range)
                        <div class="text-muted">
                            Kisaran: <strong class="text-ink">{{ $business->price_range }}</strong>
                        </div>
                    @endif
                </div>

                @if($business->activePromotion)
                    <div class="rounded-xl border border-gold/50 bg-gold-soft p-4 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-gold-dark">Promo Kampanye Aktif</span>
                            <span class="px-2 py-0.5 rounded bg-gold text-white text-[10px] font-semibold">Sponsored</span>
                        </div>
                        <p class="font-display font-bold text-base text-ink">{{ $business->activePromotion->title }}</p>
                        @if($business->activePromotion->discount_text)
                            <p class="text-sm font-semibold text-olive">{{ $business->activePromotion->discount_text }}</p>
                        @endif
                        @if($business->activePromotion->terms_conditions)
                            <p class="text-xs text-muted">{{ $business->activePromotion->terms_conditions }}</p>
                        @endif
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-3">
                    @if($business->whatsapp)
                        <a href="{{ route('businesses.click', ['business' => $business->slug, 'type' => 'whatsapp']) }}" target="_blank" rel="noopener" class="btn-primary flex-1">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            Hubungi WhatsApp
                        </a>
                    @endif

                    @if($business->latitude && $business->longitude)
                        <a href="{{ route('businesses.click', ['business' => $business->slug, 'type' => 'location']) }}" target="_blank" rel="noopener" class="btn-outline flex-1">
                            <i data-lucide="navigation" class="w-4 h-4 text-olive"></i>
                            Petunjuk Arah
                        </a>
                    @endif
                </div>

                <div class="flex items-center justify-between gap-3 pt-2 border-t border-border">
                    @auth
                        <form method="POST" action="{{ route('businesses.bookmark.toggle', $business->slug) }}">
                            @csrf
                            <button type="submit" class="btn-outline text-xs py-2 px-3">
                                <i data-lucide="bookmark" class="w-4 h-4 {{ $isBookmarked ? 'text-gold fill-gold' : 'text-ink' }}"></i>
                                <span>{{ $isBookmarked ? 'Tersimpan di Bookmark' : 'Simpan Tempat' }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-outline text-xs py-2 px-3">
                            <i data-lucide="bookmark" class="w-4 h-4"></i>
                            Masuk untuk Menyimpan
                        </a>
                    @endauth

                    @auth
                        <button type="button" onclick="document.getElementById('report-panel').classList.toggle('hidden')" class="text-xs font-medium text-muted hover:text-red-700 underline">
                            Laporkan Informasi
                        </button>
                    @endauth
                </div>

                @auth
                    <form id="report-panel" method="POST" action="{{ route('businesses.reports.store', $business->slug) }}" class="hidden pt-3 border-t border-border space-y-3">
                        @csrf
                        <p class="text-xs font-semibold text-ink">Laporkan Ketidaksesuaian Data</p>
                        <select name="reason" required class="input-heritage text-sm">
                            <option value="Alamat atau koordinat tidak sesuai">Alamat atau koordinat tidak sesuai</option>
                            <option value="Nomor kontak tidak aktif">Nomor kontak tidak aktif</option>
                            <option value="Usaha sudah tutup permanen">Usaha sudah tutup permanen</option>
                            <option value="Konten tidak pantas">Konten tidak pantas</option>
                        </select>
                        <textarea name="description" rows="2" placeholder="Jelaskan detail laporan Anda..." class="input-heritage text-sm"></textarea>
                        <button type="submit" class="btn-outline text-xs py-2">Kirim Laporan</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    {{-- Details + Operating Hours + Map --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 space-y-8">
            <section class="heritage-card p-6 sm:p-8 space-y-4">
                <h2 class="font-display text-2xl font-bold text-ink">Tentang {{ $business->name }}</h2>
                <div class="text-sm sm:text-base text-ink/90 leading-relaxed whitespace-pre-line">{{ $business->description }}</div>

                @if($business->local_story)
                    <div class="mt-6 rounded-xl bg-cream p-5 border border-border space-y-2">
                        <p class="text-xs font-semibold uppercase tracking-widest text-olive">Kisah Warisan Lokal</p>
                        <p class="text-sm leading-relaxed text-ink">{{ $business->local_story }}</p>
                    </div>
                @endif
            </section>

            {{-- Products / Menu --}}
            <section class="heritage-card p-6 sm:p-8 space-y-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-2xl font-bold text-ink">Produk & Menu Unggulan</h2>
                    <span class="text-xs text-muted">{{ $business->products->count() }} item tersedia</span>
                </div>

                @if($business->products->isEmpty())
                    <p class="text-sm text-muted">Pemilik belum menambahkan daftar produk atau menu.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($business->products as $product)
                            <div class="rounded-xl border border-border p-4 bg-cream-soft flex gap-3.5 items-start">
                                @if($product->image)
                                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover shrink-0 border border-border">
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-sm text-ink">{{ $product->name }}</h3>
                                        @if($product->is_signature)
                                            <span class="px-2 py-0.5 rounded bg-gold-soft text-gold-dark text-[10px] font-semibold shrink-0">Andalan</span>
                                        @endif
                                    </div>
                                    <p class="text-sm font-bold text-olive mt-0.5">{{ $product->formattedPrice() }}</p>
                                    @if($product->description)
                                        <p class="text-xs text-muted mt-1">{{ $product->description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Reviews & Ratings --}}
            <section class="heritage-card p-6 sm:p-8 space-y-6" id="ulasan">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="font-display text-2xl font-bold text-ink">Ulasan Pengunjung</h2>
                        <p class="text-sm text-muted">Rata-rata {{ number_format($business->rating_avg, 1) }} dari 5 berdasarkan {{ $business->reviews_count }} ulasan.</p>
                    </div>
                </div>

                @auth
                    @can('create', [\App\Models\Review::class, $business])
                        @if($userReview)
                            <div class="rounded-xl border border-olive/30 bg-olive-soft p-5 space-y-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-semibold text-ink">Ulasan Anda</p>
                                    <form method="POST" action="{{ route('reviews.destroy', $userReview) }}" data-confirm="Hapus ulasan Anda untuk {{ $business->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus Ulasan</button>
                                    </form>
                                </div>
                                <form method="POST" action="{{ route('reviews.update', $userReview) }}" class="space-y-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                        <select name="rating" class="input-heritage text-sm">
                                            @for($r = 5; $r >= 1; $r--)
                                                <option value="{{ $r }}" @selected($userReview->rating === $r)>{{ $r }} Bintang</option>
                                            @endfor
                                        </select>
                                        <input type="text" name="title" value="{{ $userReview->title }}" placeholder="Judul singkat ulasan" class="input-heritage text-sm sm:col-span-2">
                                    </div>
                                    <textarea name="comment" rows="3" required class="input-heritage text-sm">{{ $userReview->comment }}</textarea>
                                    <button type="submit" class="btn-primary text-xs py-2 px-4">Perbarui Ulasan</button>
                                </form>
                            </div>
                        @else
                            <form method="POST" action="{{ route('businesses.reviews.store', $business->slug) }}" class="rounded-xl border border-border bg-cream-soft p-5 space-y-3">
                                @csrf
                                <p class="text-sm font-semibold text-ink">Tulis Ulasan Anda</p>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <select name="rating" required class="input-heritage text-sm">
                                        <option value="5">5 Bintang (Sangat Baik)</option>
                                        <option value="4">4 Bintang (Baik)</option>
                                        <option value="3">3 Bintang (Cukup)</option>
                                        <option value="2">2 Bintang (Kurang)</option>
                                        <option value="1">1 Bintang (Buruk)</option>
                                    </select>
                                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul singkat pengalaman Anda" class="input-heritage text-sm sm:col-span-2">
                                </div>
                                <textarea name="comment" rows="3" required placeholder="Ceritakan pengalaman Anda mengunjungi tempat ini (min. 10 karakter)..." class="input-heritage text-sm">{{ old('comment') }}</textarea>
                                <button type="submit" class="btn-primary text-sm">Kirim Ulasan</button>
                            </form>
                        @endif
                    @endcan
                @else
                    <div class="rounded-xl border border-border bg-cream-soft p-4 flex items-center justify-between gap-4">
                        <p class="text-sm text-muted">Ingin berbagi pengalaman mengunjungi {{ $business->name }}?</p>
                        <a href="{{ route('login') }}" class="btn-outline text-xs py-2 px-4 shrink-0">Masuk untuk Mengulas</a>
                    </div>
                @endauth

                @if($reviews->isEmpty())
                    <p class="text-sm text-muted">Belum ada ulasan pengunjung untuk tempat ini.</p>
                @else
                    <div class="divide-y divide-border space-y-4">
                        @foreach($reviews as $review)
                            <div class="pt-4 first:pt-0 space-y-2.5">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-sm text-ink">{{ $review->user?->name ?? 'Pengunjung' }}</p>
                                        <p class="text-xs text-muted">{{ $review->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                    <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md bg-cream text-xs font-bold text-ink">
                                        <i data-lucide="star" class="w-3.5 h-3.5 text-gold fill-gold"></i>
                                        {{ $review->rating }}/5
                                    </div>
                                </div>
                                @if($review->title)
                                    <p class="font-semibold text-sm text-ink">{{ $review->title }}</p>
                                @endif
                                <p class="text-sm text-ink/85 leading-relaxed">{{ $review->comment }}</p>

                                @if($review->reply)
                                    <div class="ml-4 pl-4 border-l-2 border-olive bg-cream-soft rounded-r-lg p-3 space-y-1">
                                        <p class="text-xs font-semibold text-olive">Balasan Pemilik Usaha</p>
                                        <p class="text-sm text-ink/90">{{ $review->reply->reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div>
                        {{ $reviews->links() }}
                    </div>
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            {{-- Operating Hours --}}
            <section class="heritage-card p-6 space-y-4">
                <h2 class="font-display text-xl font-bold text-ink">Jam Operasional</h2>
                @if($business->operatingHours->isEmpty())
                    <p class="text-sm text-muted">Jam operasional belum diatur.</p>
                @else
                    <ul class="divide-y divide-border text-sm">
                        @foreach($business->operatingHours as $hour)
                            <li class="py-2.5 flex items-center justify-between">
                                <span class="font-medium text-ink">{{ $hour->dayName() }}</span>
                                @if($hour->is_closed)
                                    <span class="text-xs font-semibold text-red-700">Tutup</span>
                                @else
                                    <span class="text-muted">{{ substr((string) $hour->open_time, 0, 5) }} - {{ substr((string) $hour->close_time, 0, 5) }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Location Mini Map --}}
            @if($business->latitude && $business->longitude)
                <section class="heritage-card p-6 space-y-3">
                    <h2 class="font-display text-xl font-bold text-ink">Lokasi di Peta</h2>
                    <div id="business-detail-map" class="w-full h-56 rounded-xl overflow-hidden border border-border"></div>
                    <p class="text-xs text-muted">Koordinat: {{ $business->latitude }}, {{ $business->longitude }}</p>
                </section>
            @endif
        </aside>
    </div>

    {{-- Related Recommendations --}}
    @if($relatedBusinesses->isNotEmpty())
        <section class="pt-6 space-y-5">
            <h2 class="font-display text-2xl font-bold text-ink">Rekomendasi Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedBusinesses as $rel)
                    <x-business-card :business="$rel" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
@if($business->latitude && $business->longitude)
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const mapEl = document.getElementById('business-detail-map');
        if (!mapEl || !window.L) return;

        const lat = {{ (float) $business->latitude }};
        const lng = {{ (float) $business->longitude }};
        const map = window.L.map('business-detail-map').setView([lat, lng], 14);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
        window.L.marker([lat, lng]).addTo(map).bindPopup(@json($business->name)).openPopup();
    });
</script>
@endif
@endpush
