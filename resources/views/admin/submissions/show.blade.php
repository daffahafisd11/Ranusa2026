@extends('layouts.dashboard')

@section('title', 'Periksa Pengajuan | Admin RANUSA')
@section('page_title', $submission->title)
@section('page_subtitle', 'Dikirim oleh ' . ($submission->user?->name ?? '-') . ' | Status: ' . $submission->statusLabel())

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 heritage-card p-6 space-y-4">
        @if($submission->cover_image)
            <img src="{{ $submission->coverImageUrl() }}" alt="{{ $submission->title }}" class="w-full h-56 object-cover rounded-xl border border-border">
        @endif
        <p class="text-xs text-muted">{{ $submission->category?->name }} &bull; {{ $submission->region?->name }}, {{ $submission->region?->province }}</p>
        <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $submission->description }}</p>
        @if($submission->local_story)
            <div class="p-4 rounded-xl bg-cream border border-border text-sm">{{ $submission->local_story }}</div>
        @endif
        <div class="text-sm space-y-1 pt-2 border-t border-border">
            <p><strong>Alamat:</strong> {{ $submission->address }}</p>
            <p><strong>Koordinat:</strong> {{ $submission->latitude ?: '-' }}, {{ $submission->longitude ?: '-' }}</p>
            <p><strong>WhatsApp:</strong> {{ $submission->contact_whatsapp ?: '-' }}</p>
        </div>
    </div>

    <aside class="lg:col-span-5 space-y-6">
        <form method="POST" action="{{ route('admin.submissions.status', $submission) }}" class="heritage-card p-6 space-y-4">
            @csrf
            <h2 class="font-display text-xl font-bold text-ink">Proses Verifikasi</h2>

            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Ubah Status</label>
                <select name="status" required class="input-heritage text-sm">
                    <option value="under_review" @selected($submission->status === 'under_review')>Sedang Ditinjau (Under Review)</option>
                    <option value="approved" @selected($submission->status === 'approved')>Setujui (Approved)</option>
                    <option value="revision_required" @selected($submission->status === 'revision_required')>Minta Revisi (Revision Required)</option>
                    <option value="rejected" @selected($submission->status === 'rejected')>Tolak (Rejected)</option>
                </select>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink">
                <input type="checkbox" name="publish_business" value="1" checked class="rounded border-border text-olive">
                <span>Otomatis terbitkan sebagai halaman Bisnis saat disetujui</span>
            </label>

            <div>
                <label class="block text-xs font-semibold text-ink mb-1">Catatan Pemeriksaan / Alasan</label>
                <textarea name="admin_notes" rows="3" placeholder="Wajib diisi jika menolak atau meminta revisi..." class="input-heritage text-sm">{{ old('admin_notes', $submission->admin_notes) }}</textarea>
            </div>

            <button type="submit" class="btn-primary w-full text-sm">Simpan Status Verifikasi</button>
        </form>

        <section class="heritage-card p-6 space-y-3">
            <h2 class="font-display text-lg font-bold text-ink">Riwayat Status (submission_histories)</h2>
            <ol class="space-y-3 border-l-2 border-border pl-4 ml-1 text-xs">
                @foreach($submission->histories as $h)
                    <li>
                        <span class="font-bold text-olive uppercase">{{ str_replace('_', ' ', $h->to_status) }}</span>
                        <p class="text-ink mt-0.5">{{ $h->note }}</p>
                        <p class="text-muted mt-0.5">{{ $h->actor?->name ?? 'Sistem' }} &bull; {{ $h->created_at->translatedFormat('d M Y H:i') }}</p>
                    </li>
                @endforeach
            </ol>
        </section>
    </aside>
</div>
@endsection
