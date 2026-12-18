@extends('layouts.dashboard')

@section('title', 'Paket Promosi | Admin RANUSA')
@section('page_title', 'Manajemen Paket Promosi')
@section('page_subtitle', 'Atur harga, durasi hari aktif, serta batasan foto dan produk untuk paket Premium Owner.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <form method="POST" action="{{ route('admin.packages.store') }}" class="lg:col-span-4 heritage-card p-6 space-y-4 h-fit">
        @csrf
        <h2 class="font-display text-xl font-bold text-ink">Buat Paket Promosi</h2>
        <div>
            <label class="block text-xs font-semibold text-ink mb-1">Nama Paket</label>
            <input type="text" name="name" required class="input-heritage text-sm">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="30000" required min="1000" class="input-heritage text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Durasi (Hari)</label>
                <input type="number" name="duration_days" value="30" required min="1" class="input-heritage text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Min. Foto</label>
                <input type="number" name="max_photos" value="20" required min="5" class="input-heritage text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Maks. Produk</label>
                <input type="number" name="max_products" value="50" required min="10" class="input-heritage text-sm">
            </div>
        </div>
        <textarea name="description" rows="2" placeholder="Deskripsi manfaat paket..." class="input-heritage text-sm"></textarea>
        <div class="space-y-1.5 text-xs">
            <label class="flex items-center gap-2"><input type="checkbox" name="includes_featured" value="1" checked> Featured Business</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="includes_spotlight" value="1" checked> Homepage Spotlight</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="includes_promo_campaign" value="1" checked> Promo Campaign</label>
            <label class="flex items-center gap-2"><input type="checkbox" name="includes_advanced_analytics" value="1" checked> Advanced Analytics</label>
        </div>
        <button type="submit" class="btn-primary w-full text-sm">Tambah Paket</button>
    </form>

    <div class="lg:col-span-8 space-y-4">
        @foreach($packages as $pkg)
            <div class="heritage-card p-6 space-y-4">
                <form method="POST" action="{{ route('admin.packages.update', $pkg) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <input type="text" name="name" value="{{ $pkg->name }}" required class="font-display font-bold text-lg text-ink input-heritage max-w-md">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold">
                            <input type="checkbox" name="is_active" value="1" @checked($pkg->is_active)>
                            Paket Aktif
                        </label>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div>
                            <label class="block text-[11px] text-muted mb-1">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ $pkg->price }}" required class="input-heritage text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-muted mb-1">Durasi (Hari)</label>
                            <input type="number" name="duration_days" value="{{ $pkg->duration_days }}" required class="input-heritage text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-muted mb-1">Maks. Foto</label>
                            <input type="number" name="max_photos" value="{{ $pkg->max_photos }}" required class="input-heritage text-sm">
                        </div>
                        <div>
                            <label class="block text-[11px] text-muted mb-1">Maks. Produk</label>
                            <input type="number" name="max_products" value="{{ $pkg->max_products }}" required class="input-heritage text-sm">
                        </div>
                    </div>
                    <textarea name="description" rows="2" class="input-heritage text-sm">{{ $pkg->description }}</textarea>
                    <div class="flex flex-wrap gap-4 text-xs">
                        <label class="flex items-center gap-1.5"><input type="checkbox" name="includes_featured" value="1" @checked($pkg->includes_featured)> Featured</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" name="includes_spotlight" value="1" @checked($pkg->includes_spotlight)> Spotlight</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" name="includes_promo_campaign" value="1" @checked($pkg->includes_promo_campaign)> Campaign</label>
                        <label class="flex items-center gap-1.5"><input type="checkbox" name="includes_advanced_analytics" value="1" @checked($pkg->includes_advanced_analytics)> Analytics</label>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-border">
                        <button type="submit" class="btn-outline text-xs py-2 px-4">Simpan Perubahan Paket</button>
                    </div>
                </form>

                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs text-muted">Dipakai {{ $pkg->transactions_count ?? 0 }} transaksi &bull; {{ $pkg->promotions_count ?? 0 }} promosi</span>
                    <form method="POST" action="{{ route('admin.packages.destroy', $pkg) }}" data-confirm="Hapus paket promosi {{ $pkg->name }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus Paket</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
