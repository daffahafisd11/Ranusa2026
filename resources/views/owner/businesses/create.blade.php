@extends('layouts.dashboard')

@section('title', 'Daftarkan Usaha Baru | RANUSA')
@section('page_title', 'Daftarkan Usaha Baru')
@section('page_subtitle', 'Usaha baru akan diperiksa oleh Admin terlebih dahulu sebelum tampil ke publik.')

@section('content')
<form method="POST" action="{{ route('owner.businesses.store') }}" enctype="multipart/form-data" class="heritage-card p-6 sm:p-8 space-y-6 max-w-4xl">
    @csrf

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Nama Usaha / Destinasi</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kedai Jamu Gendong Bu Warni" class="input-heritage">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-semibold text-ink mb-1.5">Kategori</label>
            <select id="category_id" name="category_id" required class="input-heritage">
                <option value="">Pilih Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="region_id" class="block text-sm font-semibold text-ink mb-1.5">Wilayah Daerah</label>
            <select id="region_id" name="region_id" required class="input-heritage">
                <option value="">Pilih Wilayah</option>
                @foreach($regions as $reg)
                    <option value="{{ $reg->id }}" @selected(old('region_id') == $reg->id)>{{ $reg->name }}, {{ $reg->province }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="business_type" class="block text-sm font-semibold text-ink mb-1.5">Jenis Usaha</label>
            <select id="business_type" name="business_type" required class="input-heritage">
                <option value="umkm" @selected(old('business_type') === 'umkm')>UMKM Lokal</option>
                <option value="culinary" @selected(old('business_type') === 'culinary')>Kuliner Tradisional</option>
                <option value="tourism" @selected(old('business_type') === 'tourism')>Destinasi Wisata</option>
                <option value="creative" @selected(old('business_type') === 'creative')>Ekonomi Kreatif</option>
            </select>
        </div>

        <div>
            <label for="price_range" class="block text-sm font-semibold text-ink mb-1.5">Kisaran Harga</label>
            <input id="price_range" type="text" name="price_range" value="{{ old('price_range') }}" placeholder="Contoh: Rp15.000 - Rp50.000" class="input-heritage">
        </div>
    </div>

    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-ink cursor-pointer">
        <input type="checkbox" name="is_hidden_gem" value="1" @checked(old('is_hidden_gem')) class="w-4 h-4 rounded border-border text-olive focus:ring-olive">
        <span>Usaha ini memiliki karakter Hidden Gem Indonesia</span>
    </label>

    <div>
        <label for="short_description" class="block text-sm font-semibold text-ink mb-1.5">Ringkasan Singkat (maks. 280 karakter)</label>
        <input id="short_description" type="text" name="short_description" value="{{ old('short_description') }}" required maxlength="280" placeholder="Kalimat singkat yang menarik minat penjelajah..." class="input-heritage">
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-ink mb-1.5">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="4" required class="input-heritage">{{ old('description') }}</textarea>
    </div>

    <div>
        <label for="local_story" class="block text-sm font-semibold text-ink mb-1.5">Kisah Lokal / Sejarah Usaha (Opsional)</label>
        <textarea id="local_story" name="local_story" rows="3" class="input-heritage">{{ old('local_story') }}</textarea>
    </div>

    <div>
        <label for="address" class="block text-sm font-semibold text-ink mb-1.5">Alamat Lengkap</label>
        <textarea id="address" name="address" rows="2" required class="input-heritage">{{ old('address') }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="latitude" class="block text-sm font-semibold text-ink mb-1.5">Latitude (Klik pada peta di bawah)</label>
            <input id="latitude" type="text" name="latitude" value="{{ old('latitude', '-7.795580') }}" class="input-heritage">
        </div>
        <div>
            <label for="longitude" class="block text-sm font-semibold text-ink mb-1.5">Longitude</label>
            <input id="longitude" type="text" name="longitude" value="{{ old('longitude', '110.369490') }}" class="input-heritage">
        </div>
    </div>

    <div id="owner-picker-map" class="w-full h-60 rounded-xl border border-border"></div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <label for="whatsapp" class="block text-sm font-semibold text-ink mb-1.5">Nomor WhatsApp</label>
            <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="0812xxxxxxxx" class="input-heritage">
        </div>
        <div>
            <label for="instagram" class="block text-sm font-semibold text-ink mb-1.5">Instagram (Opsional)</label>
            <input id="instagram" type="text" name="instagram" value="{{ old('instagram') }}" placeholder="@namausaha" class="input-heritage">
        </div>
        <div>
            <label for="website" class="block text-sm font-semibold text-ink mb-1.5">Website (Opsional)</label>
            <input id="website" type="url" name="website" value="{{ old('website') }}" placeholder="https://..." class="input-heritage">
        </div>
    </div>

    <div>
        <label for="cover_image" class="block text-sm font-semibold text-ink mb-1.5">Foto Sampul Utama (JPG/PNG/WebP, maks. 3MB)</label>
        <input id="cover_image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm text-muted">
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="btn-primary">Simpan & Ajukan Verifikasi</button>
        <a href="{{ route('owner.businesses.index') }}" class="btn-outline">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('owner-picker-map');
        const latInput = document.getElementById('latitude');
        const lngInput = document.getElementById('longitude');
        if (!el || !window.L) return;

        const initLat = parseFloat(latInput.value) || -7.795580;
        const initLng = parseFloat(lngInput.value) || 110.369490;
        const map = window.L.map(el).setView([initLat, initLng], 12);
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);
        const marker = window.L.marker([initLat, initLng], { draggable: true }).addTo(map);

        const updateInputs = (lat, lng) => {
            latInput.value = lat.toFixed(6);
            lngInput.value = lng.toFixed(6);
        };

        map.on('click', (e) => {
            marker.setLatLng(e.latlng);
            updateInputs(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', () => {
            const pos = marker.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });
    });
</script>
@endpush
