@extends('layouts.dashboard')

@section('title', 'Revisi Pengajuan | RANUSA')
@section('page_title', 'Perbarui Pengajuan')
@section('page_subtitle', 'Lengkapi perbaikan sesuai catatan kurator untuk ditinjau kembali.')

@section('content')
<form method="POST" action="{{ route('user.submissions.update', $submission) }}" enctype="multipart/form-data" class="heritage-card p-6 sm:p-8 space-y-5 max-w-3xl">
    @csrf
    @method('PUT')

    @if($submission->admin_notes)
        <div class="p-4 rounded-xl bg-gold-soft border border-gold/40 text-sm text-ink">
            <strong class="block text-xs uppercase text-gold-dark mb-1">Catatan Revisi Admin:</strong>
            {{ $submission->admin_notes }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="sm:col-span-2">
            <label for="title" class="block text-sm font-semibold text-ink mb-1.5">Nama Usaha / Potensi Daerah</label>
            <input id="title" type="text" name="title" value="{{ old('title', $submission->title) }}" required class="input-heritage">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-semibold text-ink mb-1.5">Kategori</label>
            <select id="category_id" name="category_id" required class="input-heritage">
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(old('category_id', $submission->category_id) == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="region_id" class="block text-sm font-semibold text-ink mb-1.5">Wilayah Daerah</label>
            <select id="region_id" name="region_id" required class="input-heritage">
                @foreach($regions as $reg)
                    <option value="{{ $reg->id }}" @selected(old('region_id', $submission->region_id) == $reg->id)>{{ $reg->name }}, {{ $reg->province }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="business_type" class="block text-sm font-semibold text-ink mb-1.5">Jenis Potensi</label>
            <select id="business_type" name="business_type" required class="input-heritage">
                <option value="umkm" @selected(old('business_type', $submission->business_type) === 'umkm')>UMKM Lokal</option>
                <option value="culinary" @selected(old('business_type', $submission->business_type) === 'culinary')>Kuliner Tradisional</option>
                <option value="tourism" @selected(old('business_type', $submission->business_type) === 'tourism')>Destinasi Wisata</option>
                <option value="creative" @selected(old('business_type', $submission->business_type) === 'creative')>Ekonomi Kreatif</option>
            </select>
        </div>

        <div>
            <label for="contact_whatsapp" class="block text-sm font-semibold text-ink mb-1.5">Kontak WhatsApp</label>
            <input id="contact_whatsapp" type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $submission->contact_whatsapp) }}" class="input-heritage">
        </div>
    </div>

    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-ink cursor-pointer">
        <input type="checkbox" name="is_hidden_gem" value="1" @checked(old('is_hidden_gem', $submission->is_hidden_gem)) class="w-4 h-4 rounded border-border text-olive focus:ring-olive">
        <span>Usulkan sebagai Hidden Gem Indonesia</span>
    </label>

    <div>
        <label for="description" class="block text-sm font-semibold text-ink mb-1.5">Deskripsi Lengkap</label>
        <textarea id="description" name="description" rows="4" required class="input-heritage">{{ old('description', $submission->description) }}</textarea>
    </div>

    <div>
        <label for="local_story" class="block text-sm font-semibold text-ink mb-1.5">Cerita Lokal</label>
        <textarea id="local_story" name="local_story" rows="3" class="input-heritage">{{ old('local_story', $submission->local_story) }}</textarea>
    </div>

    <div>
        <label for="address" class="block text-sm font-semibold text-ink mb-1.5">Alamat Lengkap</label>
        <textarea id="address" name="address" rows="2" required class="input-heritage">{{ old('address', $submission->address) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="latitude" class="block text-sm font-semibold text-ink mb-1.5">Latitude</label>
            <input id="latitude" type="text" name="latitude" value="{{ old('latitude', $submission->latitude) }}" class="input-heritage">
        </div>
        <div>
            <label for="longitude" class="block text-sm font-semibold text-ink mb-1.5">Longitude</label>
            <input id="longitude" type="text" name="longitude" value="{{ old('longitude', $submission->longitude) }}" class="input-heritage">
        </div>
    </div>

    <div>
        <label for="cover_image" class="block text-sm font-semibold text-ink mb-1.5">Ganti Foto Pendukung (Opsional)</label>
        <input id="cover_image" type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm text-muted">
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary">Kirim Revisi</button>
        <a href="{{ route('user.submissions.show', $submission) }}" class="btn-outline">Batal</a>
    </div>
</form>
@endsection
