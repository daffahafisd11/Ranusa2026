@extends('layouts.dashboard')

@section('title', 'Pengaturan Situs | Admin RANUSA')
@section('page_title', 'Pengaturan Situs & Konten Homepage')
@section('page_subtitle', 'Kelola judul hero homepage dan informasi kontak resmi platform RANUSA.')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="heritage-card p-6 sm:p-8 space-y-5 max-w-3xl">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-ink mb-1.5">Nama Situs</label>
            <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required class="input-heritage">
        </div>
        <div>
            <label class="block text-sm font-semibold text-ink mb-1.5">Tagline Platform</label>
            <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']) }}" required class="input-heritage">
        </div>
    </div>

    <div>
        <label class="block text-sm font-semibold text-ink mb-1.5">Judul Utama Hero Homepage</label>
        <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" required class="input-heritage">
    </div>

    <div>
        <label class="block text-sm font-semibold text-ink mb-1.5">Subjudul Hero Homepage</label>
        <textarea name="hero_subtitle" rows="3" required class="input-heritage">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-semibold text-ink mb-1.5">Email Kontak Resmi</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" required class="input-heritage">
        </div>
        <div>
            <label class="block text-sm font-semibold text-ink mb-1.5">WhatsApp Resmi</label>
            <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $settings['contact_whatsapp']) }}" required class="input-heritage">
        </div>
    </div>

    <button type="submit" class="btn-primary">Simpan Pengaturan</button>
</form>
@endsection
