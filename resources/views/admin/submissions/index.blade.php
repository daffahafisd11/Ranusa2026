@extends('layouts.dashboard')

@section('title', 'Verifikasi Pengajuan | Admin RANUSA')
@section('page_title', 'Verifikasi Pengajuan Potensi Lokal')
@section('page_subtitle', 'Periksa pengajuan dari pengguna dan catat setiap perubahan status.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.submissions.index') }}" class="heritage-card p-4 flex flex-wrap gap-3 items-center">
        <select name="status" class="input-heritage max-w-xs">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Menunggu</option>
            <option value="under_review" @selected($status === 'under_review')>Sedang Ditinjau</option>
            <option value="approved" @selected($status === 'approved')>Disetujui</option>
            <option value="revision_required" @selected($status === 'revision_required')>Perlu Revisi</option>
            <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
        </select>
        <button type="submit" class="btn-primary text-sm">Filter</button>
    </form>

    <div class="heritage-card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-soft border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3.5">Judul Pengajuan</th>
                    <th class="px-5 py-3.5">Pengirim</th>
                    <th class="px-5 py-3.5">Wilayah & Kategori</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($submissions as $sub)
                    <tr class="hover:bg-cream-soft/50">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $sub->title }}</p>
                            @if($sub->is_hidden_gem)<span class="text-[11px] font-semibold text-gold">Hidden Gem</span>@endif
                        </td>
                        <td class="px-5 py-4 text-muted">{{ $sub->user?->name }}</td>
                        <td class="px-5 py-4 text-muted">{{ $sub->region?->name }} &bull; {{ $sub->category?->name }}</td>
                        <td class="px-5 py-4"><span class="px-2.5 py-1 rounded bg-cream text-xs font-semibold">{{ $sub->statusLabel() }}</span></td>
                        <td class="px-5 py-4 text-right">
                            <a href="{{ route('admin.submissions.show', $sub) }}" class="btn-outline text-xs py-1.5 px-3">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada pengajuan ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $submissions->links() }}</div>
</div>
@endsection
