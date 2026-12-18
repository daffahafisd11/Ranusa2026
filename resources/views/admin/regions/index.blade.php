@extends('layouts.dashboard')

@section('title', 'Wilayah Daerah | Admin RANUSA')
@section('page_title', 'Manajemen Wilayah Nusantara')
@section('page_subtitle', 'Kelola kota, kabupaten, dan kawasan tujuan eksplorasi RANUSA.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('admin.regions.store') }}" class="lg:col-span-4 heritage-card p-6 space-y-4 h-fit">
        @csrf
        <h2 class="font-display text-xl font-bold text-ink">Tambah Wilayah Baru</h2>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Nama Kota / Kabupaten / Kawasan</label>
            <input type="text" name="name" required class="input-heritage text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Provinsi</label>
            <input type="text" name="province" required class="input-heritage text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Tipe</label>
            <select name="type" required class="input-heritage text-sm">
                <option value="kota">Kota</option>
                <option value="kabupaten">Kabupaten</option>
                <option value="kawasan">Kawasan</option>
                <option value="provinsi">Provinsi</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <input type="text" name="latitude" placeholder="Latitude" class="input-heritage text-sm">
            <input type="text" name="longitude" placeholder="Longitude" class="input-heritage text-sm">
        </div>
        <textarea name="description" rows="2" placeholder="Deskripsi singkat daerah..." class="input-heritage text-sm"></textarea>
        <label class="inline-flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_featured" value="1">
            Tampilkan di Destinasi Populer Homepage
        </label>
        <button type="submit" class="btn-primary w-full text-sm">Simpan Wilayah</button>
    </form>

    <div class="lg:col-span-8 space-y-3">
        @foreach($regions as $region)
            <div class="heritage-card p-5 space-y-3">
                <form method="POST" action="{{ route('admin.regions.update', $region) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $region->name }}" required class="sm:col-span-4 input-heritage text-sm">
                    <input type="text" name="province" value="{{ $region->province }}" required class="sm:col-span-3 input-heritage text-sm">
                    <select name="type" class="sm:col-span-2 input-heritage text-sm">
                        <option value="kota" @selected($region->type === 'kota')>Kota</option>
                        <option value="kabupaten" @selected($region->type === 'kabupaten')>Kabupaten</option>
                        <option value="kawasan" @selected($region->type === 'kawasan')>Kawasan</option>
                        <option value="provinsi" @selected($region->type === 'provinsi')>Provinsi</option>
                    </select>
                    <label class="sm:col-span-2 inline-flex items-center gap-1 text-xs">
                        <input type="checkbox" name="is_featured" value="1" @checked($region->is_featured)>
                        Populer ({{ $region->businesses_count }})
                    </label>
                    <div class="sm:col-span-1 flex justify-end">
                        <button type="submit" class="btn-outline text-xs py-2 px-3">Simpan</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.regions.destroy', $region) }}" data-confirm="{{ $region->businesses_count > 0 ? "Wilayah {$region->name} memiliki {$region->businesses_count} usaha. Menghapusnya akan memindahkan usaha tersebut ke wilayah lain. Lanjutkan?" : "Hapus wilayah {$region->name}?" }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus Wilayah</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
