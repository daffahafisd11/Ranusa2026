@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan | RANUSA')
@section('page_title', $submission->title)
@section('page_subtitle', 'Riwayat status dan catatan verifikasi pengajuan potensi lokal.')

@section('header_actions')
    @can('update', $submission)
        <a href="{{ route('user.submissions.edit', $submission) }}" class="btn-accent text-sm">Edit / Ajukan Revisi</a>
    @endcan
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 heritage-card p-6 space-y-5">
        <div class="flex items-center justify-between gap-3">
            <span class="px-3 py-1 rounded-md bg-olive-soft text-olive text-xs font-bold">{{ $submission->statusLabel() }}</span>
            <span class="text-xs text-muted">Dikirim {{ $submission->created_at->translatedFormat('d M Y, H:i') }}</span>
        </div>

        @if($submission->cover_image)
            <img src="{{ $submission->coverImageUrl() }}" alt="{{ $submission->title }}" class="w-full h-56 object-cover rounded-xl border border-border">
        @endif

        <div class="space-y-2">
            <p class="text-xs text-muted">{{ $submission->category?->name }} &bull; {{ $submission->region?->name }}, {{ $submission->region?->province }}</p>
            <p class="text-sm text-ink leading-relaxed whitespace-pre-line">{{ $submission->description }}</p>
        </div>

        @if($submission->local_story)
            <div class="p-4 rounded-xl bg-cream border border-border space-y-1">
                <p class="text-xs font-semibold uppercase text-olive">Cerita Lokal</p>
                <p class="text-sm text-ink">{{ $submission->local_story }}</p>
            </div>
        @endif

        <div class="text-sm space-y-1 pt-2 border-t border-border">
            <p><strong class="text-ink">Alamat:</strong> <span class="text-muted">{{ $submission->address }}</span></p>
            @if($submission->contact_whatsapp)
                <p><strong class="text-ink">WhatsApp:</strong> <span class="text-muted">{{ $submission->contact_whatsapp }}</span></p>
            @endif
            @if($submission->business)
                <p class="pt-2">
                    <a href="{{ route('businesses.show', $submission->business->slug) }}" class="btn-primary text-xs py-2">Lihat Halaman Bisnis Terbit</a>
                </p>
            @endif
        </div>
    </div>

    <aside class="lg:col-span-5 heritage-card p-6 space-y-4 h-fit">
        <h2 class="font-display text-xl font-bold text-ink">Riwayat Pemeriksaan</h2>

        @if($submission->admin_notes)
            <div class="p-4 rounded-xl bg-gold-soft border border-gold/40 space-y-1">
                <p class="text-xs font-bold uppercase text-gold-dark">Catatan Kurator Terakhir</p>
                <p class="text-sm text-ink">{{ $submission->admin_notes }}</p>
            </div>
        @endif

        <ol class="space-y-4 border-l-2 border-border pl-4 ml-1">
            @foreach($submission->histories as $history)
                <li class="relative">
                    <span class="text-xs font-bold text-olive uppercase">{{ str_replace('_', ' ', $history->to_status) }}</span>
                    <p class="text-sm text-ink mt-0.5">{{ $history->note }}</p>
                    <p class="text-[11px] text-muted mt-1">
                        Oleh {{ $history->actor?->name ?? 'Sistem' }} &bull; {{ $history->created_at->translatedFormat('d M Y, H:i') }}
                    </p>
                </li>
            @endforeach
        </ol>
    </aside>
</div>
@endsection
