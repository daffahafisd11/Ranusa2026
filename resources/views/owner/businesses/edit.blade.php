@extends('layouts.dashboard')

@section('title', 'Kelola Usaha | RANUSA')
@section('page_title', 'Kelola: ' . $business->name)
@section('page_subtitle', 'Status: ' . $business->statusLabel() . ' | Paket: ' . ($business->hasActivePromotion() ? 'Premium Aktif' : 'Free Owner'))

@section('header_actions')
    @if($business->status === \App\Models\Business::STATUS_APPROVED)
        <a href="{{ route('businesses.show', $business->slug) }}" target="_blank" class="btn-outline text-sm">Lihat Halaman Publik</a>
    @endif
@endsection

@section('content')
<div class="space-y-8">
    @if($business->rejection_reason)
        <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-900">
            <strong>Catatan Admin:</strong> {{ $business->rejection_reason }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Left: Profile & Operating Hours --}}
        <div class="lg:col-span-7 space-y-8">
            <form method="POST" action="{{ route('owner.businesses.update', $business) }}" enctype="multipart/form-data" class="heritage-card p-6 space-y-4">
                @csrf
                @method('PUT')
                <h2 class="font-display text-xl font-bold text-ink">Informasi Profil Usaha</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-ink mb-1">Nama Usaha</label>
                        <input type="text" name="name" value="{{ old('name', $business->name) }}" required class="input-heritage">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Kategori</label>
                        <select name="category_id" required class="input-heritage">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $business->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Wilayah</label>
                        <select name="region_id" required class="input-heritage">
                            @foreach($regions as $reg)
                                <option value="{{ $reg->id }}" @selected(old('region_id', $business->region_id) == $reg->id)>{{ $reg->name }}, {{ $reg->province }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Jenis</label>
                        <select name="business_type" required class="input-heritage">
                            <option value="umkm" @selected($business->business_type === 'umkm')>UMKM Lokal</option>
                            <option value="culinary" @selected($business->business_type === 'culinary')>Kuliner Tradisional</option>
                            <option value="tourism" @selected($business->business_type === 'tourism')>Destinasi Wisata</option>
                            <option value="creative" @selected($business->business_type === 'creative')>Ekonomi Kreatif</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Kisaran Harga</label>
                        <input type="text" name="price_range" value="{{ old('price_range', $business->price_range) }}" class="input-heritage">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-ink cursor-pointer">
                    <input type="checkbox" name="is_hidden_gem" value="1" @checked(old('is_hidden_gem', $business->is_hidden_gem)) class="w-4 h-4 rounded border-border text-olive">
                    <span>Tandai sebagai potensi Hidden Gem</span>
                </label>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Ringkasan Singkat</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $business->short_description) }}" required class="input-heritage">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Deskripsi Lengkap</label>
                    <textarea name="description" rows="4" required class="input-heritage">{{ old('description', $business->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Cerita Lokal</label>
                    <textarea name="local_story" rows="3" class="input-heritage">{{ old('local_story', $business->local_story) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="2" required class="input-heritage">{{ old('address', $business->address) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Latitude</label>
                        <input type="text" name="latitude" value="{{ old('latitude', $business->latitude) }}" class="input-heritage">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Longitude</label>
                        <input type="text" name="longitude" value="{{ old('longitude', $business->longitude) }}" class="input-heritage">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">WhatsApp</label>
                        <input type="text" name="whatsapp" value="{{ old('whatsapp', $business->whatsapp) }}" class="input-heritage">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-ink mb-1">Instagram</label>
                        <input type="text" name="instagram" value="{{ old('instagram', $business->instagram) }}" class="input-heritage">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-ink mb-1">Ganti Sampul Usaha (Opsional)</label>
                    <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp" class="text-sm text-muted">
                </div>

                <button type="submit" class="btn-primary">Simpan Perubahan Profil</button>
            </form>

            {{-- Operating Hours --}}
            <form method="POST" action="{{ route('owner.businesses.hours.update', $business) }}" class="heritage-card p-6 space-y-4">
                @csrf
                @method('PUT')
                <h2 class="font-display text-xl font-bold text-ink">Jam Operasional</h2>
                @php
                    $hoursByDay = $business->operatingHours->keyBy('day_of_week');
                @endphp
                <div class="divide-y divide-border">
                    @foreach(\App\Models\BusinessOperatingHour::DAYS as $day => $dayName)
                        @php $h = $hoursByDay->get($day); @endphp
                        <div class="py-2.5 grid grid-cols-12 gap-2 items-center text-sm">
                            <span class="col-span-4 font-medium text-ink">{{ $dayName }}</span>
                            <input type="time" name="hours[{{ $day }}][open_time]" value="{{ $h?->open_time ? substr($h->open_time, 0, 5) : '08:00' }}" class="col-span-3 px-2 py-1.5 rounded border border-border text-xs">
                            <input type="time" name="hours[{{ $day }}][close_time]" value="{{ $h?->close_time ? substr($h->close_time, 0, 5) : '20:00' }}" class="col-span-3 px-2 py-1.5 rounded border border-border text-xs">
                            <label class="col-span-2 inline-flex items-center gap-1 text-xs text-muted">
                                <input type="checkbox" name="hours[{{ $day }}][is_closed]" value="1" @checked($h?->is_closed)>
                                Tutup
                            </label>
                        </div>
                    @endforeach
                </div>
                <button type="submit" class="btn-outline text-sm">Simpan Jam Operasional</button>
            </form>
        </div>

        {{-- Right: Photos & Products with Free/Premium Quota Enforcement --}}
        <div class="lg:col-span-5 space-y-8">
            {{-- Photo Gallery --}}
            <section class="heritage-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold text-ink">Galeri Foto</h2>
                    <span class="px-2.5 py-1 rounded bg-cream text-xs font-semibold text-olive">
                        {{ $business->photos->count() }} / {{ $business->maxPhotosLimit() }} Foto
                    </span>
                </div>

                @if($business->photos->count() < $business->maxPhotosLimit())
                    <form method="POST" action="{{ route('owner.businesses.photos.store', $business) }}" enctype="multipart/form-data" class="space-y-3 p-4 rounded-xl bg-cream-soft border border-border">
                        @csrf
                        <input type="file" name="photo" required accept=".jpg,.jpeg,.png,.webp" class="text-xs text-muted w-full">
                        <input type="text" name="caption" placeholder="Keterangan foto (opsional)" class="input-heritage text-sm">
                        <button type="submit" class="btn-primary text-xs py-2 w-full">Unggah Foto</button>
                    </form>
                @else
                    <div class="p-3 rounded-lg bg-gold-soft text-xs text-gold-dark">
                        Batas foto paket Anda telah penuh. <a href="{{ route('owner.promotions.index') }}" class="font-bold underline">Aktifkan Promosi</a> untuk kapasitas hingga 20 foto.
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-3">
                    @foreach($business->photos as $photo)
                        <div class="relative rounded-xl overflow-hidden border border-border bg-cream-soft">
                            <img src="{{ $photo->url() }}" alt="{{ $photo->caption }}" class="w-full h-28 object-cover">
                            <form method="POST" action="{{ route('owner.businesses.photos.destroy', [$business, $photo]) }}" class="absolute top-2 right-2" data-confirm="Hapus foto ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-md bg-white/90 text-red-700 hover:bg-red-600 hover:text-white text-xs" title="Hapus foto">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Products / Menu --}}
            <section class="heritage-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-xl font-bold text-ink">Produk & Menu</h2>
                    <span class="px-2.5 py-1 rounded bg-cream text-xs font-semibold text-olive">
                        {{ $business->products->count() }} / {{ $business->maxProductsLimit() }} Item
                    </span>
                </div>

                @if($business->products->count() < $business->maxProductsLimit())
                    <form method="POST" action="{{ route('owner.businesses.products.store', $business) }}" enctype="multipart/form-data" class="space-y-3 p-4 rounded-xl bg-cream-soft border border-border">
                        @csrf
                        <input type="text" name="name" required placeholder="Nama produk / menu" class="input-heritage text-sm">
                        <input type="number" name="price" required min="0" placeholder="Harga (Rp)" class="input-heritage text-sm">
                        <textarea name="description" rows="2" placeholder="Deskripsi singkat produk" class="input-heritage text-sm"></textarea>
                        <label class="inline-flex items-center gap-2 text-xs text-ink">
                            <input type="checkbox" name="is_signature" value="1" class="rounded border-border text-olive">
                            Tandai sebagai produk andalan
                        </label>
                        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="text-xs text-muted w-full">
                        <button type="submit" class="btn-primary text-xs py-2 w-full">Tambah Produk</button>
                    </form>
                @endif

                <div class="divide-y divide-border">
                    @foreach($business->products as $product)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-ink truncate">{{ $product->name }}</p>
                                <p class="text-xs text-olive font-semibold">{{ $product->formattedPrice() }}</p>
                            </div>
                            <form method="POST" action="{{ route('owner.businesses.products.destroy', [$business, $product]) }}" data-confirm="Hapus produk {{ $product->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-red-700 hover:bg-red-50" aria-label="Hapus produk">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</div>
@endsection
