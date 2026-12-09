@extends('layouts.app')

@section('title', 'Peta Interaktif Potensi Daerah | RANUSA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <span class="text-xs font-semibold uppercase tracking-widest text-olive">OpenStreetMap & Leaflet</span>
            <h1 class="font-display text-3xl font-bold text-ink mt-1">Peta Interaktif Nusantara</h1>
            <p class="text-sm text-muted mt-1">Menampilkan lokasi terverifikasi UMKM, kuliner tradisional, wisata, dan hidden gems Indonesia.</p>
        </div>

        <button type="button" id="geolocate-btn" class="btn-outline text-sm shrink-0">
            <i data-lucide="locate-fixed" class="w-4 h-4 text-olive"></i>
            Gunakan Lokasi Saya
        </button>
    </div>

    <form method="GET" action="{{ route('map.index') }}" class="heritage-card p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-center">
        <select name="type" class="input-heritage">
            <option value="">Semua Jenis</option>
            <option value="umkm" @selected($type === 'umkm')>UMKM Lokal</option>
            <option value="culinary" @selected($type === 'culinary')>Kuliner Tradisional</option>
            <option value="tourism" @selected($type === 'tourism')>Destinasi Wisata</option>
            <option value="creative" @selected($type === 'creative')>Ekonomi Kreatif</option>
        </select>

        <select name="category" class="input-heritage">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <select name="region" class="input-heritage">
            <option value="">Semua Wilayah</option>
            @foreach($regions as $reg)
                <option value="{{ $reg->slug }}" @selected($regionSlug === $reg->slug)>{{ $reg->name }}</option>
            @endforeach
        </select>

        <label class="inline-flex items-center gap-2.5 px-3 py-2 text-sm font-medium text-ink cursor-pointer">
            <input type="checkbox" name="hidden_gem" value="1" @checked($onlyHiddenGems) class="w-4 h-4 rounded border-border text-olive focus:ring-olive">
            <span>Hanya Hidden Gems</span>
        </label>

        <button type="submit" class="btn-primary text-sm">Terapkan Peta</button>
    </form>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 heritage-card overflow-hidden">
            <div id="ranusa-map" class="w-full h-[480px] sm:h-[560px]"></div>
        </div>

        <aside class="lg:col-span-4 heritage-card p-5 flex flex-col max-h-[560px]">
            <div class="pb-3 border-b border-border flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-ink">Titik Lokasi ({{ $markers->count() }})</h2>
                <span class="text-xs text-muted">Klik untuk fokus</span>
            </div>

            @if($markers->isEmpty())
                <div class="py-12 text-center text-sm text-muted">
                    Tidak ada lokasi terverifikasi pada filter ini.
                </div>
            @else
                <div class="overflow-y-auto divide-y divide-border mt-2 pr-1 space-y-1">
                    @foreach($markers as $index => $m)
                        <button type="button" onclick="focusMarker({{ $index }})" class="w-full text-left py-3 px-2 rounded-lg hover:bg-cream-soft transition-colors block">
                            <div class="flex items-center justify-between gap-2 text-[11px] font-semibold">
                                <span class="text-olive uppercase">{{ $m['type_label'] }}</span>
                                @if($m['is_hidden_gem'])
                                    <span class="text-gold">Hidden Gem</span>
                                @endif
                            </div>
                            <p class="font-display font-semibold text-sm text-ink mt-0.5">{{ $m['name'] }}</p>
                            <p class="text-xs text-muted truncate">{{ $m['region'] }}</p>
                        </button>
                    @endforeach
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const markersData = @json($markers);
        const mapEl = document.getElementById('ranusa-map');
        if (!mapEl || !window.L) return;

        const map = window.L.map('ranusa-map').setView([-2.5489, 118.0149], 5);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const typeColors = {
            culinary: '#B47A45',
            tourism: '#596747',
            umkm: '#252820',
            creative: '#77776D'
        };

        const leafletMarkers = [];

        markersData.forEach((item) => {
            const color = typeColors[item.type] || '#596747';
            const marker = window.L.circleMarker([item.lat, item.lng], {
                radius: 9,
                fillColor: color,
                color: '#FFFFFF',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.92
            }).addTo(map);

            const sponsoredTag = item.is_sponsored ? '<span style="background:#B47A45;color:#fff;padding:2px 6px;border-radius:4px;font-size:10px;font-weight:600;margin-left:4px;">Sponsored</span>' : '';
            marker.bindPopup(`
                <div style="min-width:210px;font-family:'Plus Jakarta Sans',sans-serif;">
                    <div style="font-size:11px;color:#596747;font-weight:600;margin-bottom:4px;">${item.type_label}${sponsoredTag}</div>
                    <div style="font-weight:700;font-size:14px;color:#252820;margin-bottom:4px;">${item.name}</div>
                    <div style="font-size:12px;color:#77776D;margin-bottom:8px;">${item.region} &bull; Rating ${item.rating}</div>
                    <a href="${item.detail_url}" style="display:inline-block;background:#596747;color:#fff;padding:6px 10px;border-radius:6px;font-size:12px;font-weight:600;text-decoration:none;">Lihat Detail Usaha</a>
                </div>
            `);

            leafletMarkers.push({ marker, item });
        });

        if (leafletMarkers.length > 0) {
            const group = window.L.featureGroup(leafletMarkers.map((x) => x.marker));
            map.fitBounds(group.getBounds().pad(0.2));
        }

        window.focusMarker = (idx) => {
            const entry = leafletMarkers[idx];
            if (!entry) return;
            map.setView([entry.item.lat, entry.item.lng], 14, { animate: true });
            entry.marker.openPopup();
        };

        document.getElementById('geolocate-btn')?.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Peramban Anda tidak mendukung geolokasi.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const { latitude, longitude } = pos.coords;
                    window.L.marker([latitude, longitude]).addTo(map).bindPopup('Lokasi Anda saat ini').openPopup();
                    map.setView([latitude, longitude], 12);
                },
                () => {
                    alert('Izin lokasi ditolak atau tidak tersedia.');
                }
            );
        });
    });
</script>
@endpush
