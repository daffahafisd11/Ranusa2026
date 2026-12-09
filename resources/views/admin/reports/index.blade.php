@extends('layouts.dashboard')

@section('title', 'Laporan Pengguna | Admin RANUSA')
@section('page_title', 'Manajemen Laporan Informasi')
@section('page_subtitle', 'Tindak lanjuti laporan ketidakakuratan data atau pelanggaran konten.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="heritage-card p-4 flex gap-3 items-center">
        <select name="status" class="input-heritage max-w-xs">
            <option value="">Semua Status</option>
            <option value="pending" @selected($status === 'pending')>Pending</option>
            <option value="reviewed" @selected($status === 'reviewed')>Reviewed</option>
            <option value="resolved" @selected($status === 'resolved')>Resolved</option>
            <option value="dismissed" @selected($status === 'dismissed')>Dismissed</option>
        </select>
        <button type="submit" class="btn-primary text-sm">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse($reports as $report)
            <article class="heritage-card p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-ink">{{ $report->reason }}</p>
                        <p class="text-xs text-muted">
                            Pelapor: {{ $report->user?->name }} &bull; Objek: {{ class_basename($report->reportable_type) }} #{{ $report->reportable_id }}
                            @if($report->reportable && isset($report->reportable->name))
                                ({{ $report->reportable->name }})
                            @endif
                        </p>
                    </div>
                    <span class="px-2.5 py-1 rounded bg-cream text-xs font-bold uppercase">{{ $report->status }}</span>
                </div>
                @if($report->description)
                    <p class="text-sm text-ink/90">{{ $report->description }}</p>
                @endif
                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}" class="pt-3 border-t border-border flex flex-wrap gap-3 items-center">
                    @csrf
                    <select name="status" class="px-3 py-2 rounded-lg border border-border text-xs bg-white">
                        <option value="reviewed" @selected($report->status === 'reviewed')>Reviewed</option>
                        <option value="resolved" @selected($report->status === 'resolved')>Resolved</option>
                        <option value="dismissed" @selected($report->status === 'dismissed')>Dismissed</option>
                    </select>
                    <input type="text" name="resolution_note" value="{{ $report->resolution_note }}" placeholder="Catatan tindak lanjut" class="flex-1 min-w-[200px] px-3 py-2 rounded-lg border border-border text-xs">
                    <button type="submit" class="btn-primary text-xs py-2">Simpan</button>
                </form>
            </article>
        @empty
            <div class="heritage-card p-10 text-center text-sm text-muted">Belum ada laporan masuk.</div>
        @endforelse
    </div>
    <div>{{ $reports->links() }}</div>
</div>
@endsection
