@extends('layouts.dashboard')

@section('title', 'Kategori | Admin RANUSA')
@section('page_title', 'Manajemen Kategori Potensi')
@section('page_subtitle', 'Tambah dan atur kategori UMKM, kuliner, wisata, dan ekonomi kreatif.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('admin.categories.store') }}" class="lg:col-span-4 heritage-card p-6 space-y-4 h-fit">
        @csrf
        <h2 class="font-display text-xl font-bold text-ink">Tambah Kategori Baru</h2>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Nama Kategori</label>
            <input type="text" name="name" required class="input-heritage text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Tipe</label>
            <select name="type" required class="input-heritage text-sm">
                <option value="umkm">UMKM</option>
                <option value="culinary">Kuliner</option>
                <option value="tourism">Wisata</option>
                <option value="creative">Ekonomi Kreatif</option>
                <option value="hidden_gem">Hidden Gem</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Nama Ikon Lucide</label>
            <input type="text" name="icon" value="compass" class="input-heritage text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Deskripsi</label>
            <textarea name="description" rows="2" class="input-heritage text-sm"></textarea>
        </div>
        <button type="submit" class="btn-primary w-full text-sm">Simpan Kategori</button>
    </form>

    <div class="lg:col-span-8 space-y-3">
        @foreach($categories as $category)
            <div class="heritage-card p-5 space-y-3">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $category->name }}" required class="sm:col-span-3 input-heritage text-sm" placeholder="Nama kategori">
                    <select name="type" class="sm:col-span-3 input-heritage text-sm">
                        <option value="umkm" @selected($category->type === 'umkm')>UMKM</option>
                        <option value="culinary" @selected($category->type === 'culinary')>Kuliner</option>
                        <option value="tourism" @selected($category->type === 'tourism')>Wisata</option>
                        <option value="creative" @selected($category->type === 'creative')>Ekonomi Kreatif</option>
                        <option value="hidden_gem" @selected($category->type === 'hidden_gem')>Hidden Gem</option>
                    </select>
                    <input type="text" name="icon" value="{{ $category->icon }}" placeholder="Ikon Lucide" class="sm:col-span-2 input-heritage text-sm">
                    <label class="sm:col-span-2 inline-flex items-center gap-1.5 text-xs">
                        <input type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                        Aktif ({{ $category->businesses_count }})
                    </label>
                    <div class="sm:col-span-2 flex justify-end gap-2">
                        <button type="submit" class="btn-outline text-xs py-2 px-3">Simpan</button>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="{{ $category->businesses_count > 0 ? "Kategori {$category->name} memiliki {$category->businesses_count} usaha. Menghapusnya akan memindahkan usaha tersebut ke kategori lain. Lanjutkan?" : "Hapus kategori {$category->name}?" }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus Kategori</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
