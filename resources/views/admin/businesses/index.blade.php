@extends('layouts.dashboard')

@section('title', 'Kelola Bisnis | Admin RANUSA')
@section('page_title', 'Manajemen & Verifikasi Bisnis')
@section('page_subtitle', 'Kurasi pendaftaran UMKM, kuliner, wisata, dan permintaan penghapusan.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.businesses.index') }}" class="heritage-card p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha..." class="input-heritage">
        <select name="status" class="input-heritage max-w-xs">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu Verifikasi</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="revision_required" @selected($status === 'revision_required')>Perlu Revisi</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            <option value="deletion_requested" @selected($status === 'deletion_requested')>Pengajuan Hapus</option>
        </select>
        <button type="submit" class="btn-primary text-sm shrink-0">Filter</button>
    </form>

    <div class="heritage-card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-soft border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3.5">Usaha</th>
                    <th class="px-5 py-3.5">Pemilik</th>
                    <th class="px-5 py-3.5">Kategori / Wilayah</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($businesses as $business)
                    <tr class="hover:bg-cream-soft/50">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $business->name }}</p>
                            <div class="flex gap-1.5 mt-1">
                                @if($business->is_featured)<span class="px-1.5 py-0.5 rounded bg-olive-soft text-olive text-[10px] font-semibold">Unggulan</span>@endif
                                @if($business->hasActivePromotion())<span class="px-1.5 py-0.5 rounded bg-gold text-white text-[10px] font-semibold">Sponsored</span>@endif
                            </div>
                        </td>
                        <td class="px-5 py-4 text-muted">{{ $business->owner?->name }}</td>
                        <td class="px-5 py-4 text-muted">{{ $business->category?->name }}<br><span class="text-xs">{{ $business->region?->name }}</span></td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded bg-cream text-xs font-semibold text-ink">{{ $business->statusLabel() }}</span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.businesses.show', $business) }}" class="btn-outline text-xs py-1.5 px-3">Tinjau & Verifikasi</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Tidak ada data bisnis ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $businesses->links() }}</div>
</div>
@endsection
