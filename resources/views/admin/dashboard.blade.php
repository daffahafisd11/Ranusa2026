@extends('layouts.dashboard')

@section('title', 'Admin Dashboard | RANUSA')
@section('page_title', 'Dashboard Administrator RANUSA')
@section('page_subtitle', 'Statistik ekosistem, antrean verifikasi kurasi, dan pemantauan transaksi.')

@section('content')
<div class="space-y-8">
    {{-- KPIs from Database --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Penjelajah & Owner</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ $stats['total_users'] }} <span class="text-base font-sans font-normal text-muted">/ {{ $stats['total_owners'] }} Owner</span></p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Usaha Terbit / Menunggu</p>
            <p class="font-display text-3xl font-bold text-olive mt-2">{{ $stats['approved_businesses'] }} <span class="text-base font-sans font-normal text-muted">/ {{ $stats['pending_businesses'] }} antrean</span></p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pendapatan Midtrans</p>
            <p class="font-display text-2xl font-bold text-ink mt-2">Rp{{ number_format($stats['midtrans_revenue'], 0, ',', '.') }}</p>
            <p class="text-[11px] text-muted">Simulasi terpisah: Rp{{ number_format($stats['simulation_revenue'], 0, ',', '.') }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Pengajuan & Laporan</p>
            <p class="font-display text-3xl font-bold text-gold mt-2">{{ $stats['pending_submissions'] }} <span class="text-base font-sans font-normal text-muted">/ {{ $stats['pending_reports'] }} laporan</span></p>
        </div>
    </div>

    {{-- Chart.js Analytics Row --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="heritage-card p-6 space-y-3">
            <h2 class="font-display text-lg font-bold text-ink">Pertumbuhan Pengguna (7 Hari)</h2>
            <div class="h-60"><canvas id="chart-user-growth"></canvas></div>
        </section>

        <section class="heritage-card p-6 space-y-3">
            <h2 class="font-display text-lg font-bold text-ink">Bisnis per Kategori</h2>
            <div class="h-60"><canvas id="chart-categories"></canvas></div>
        </section>

        <section class="heritage-card p-6 space-y-3">
            <h2 class="font-display text-lg font-bold text-ink">Sebaran Wilayah Daerah</h2>
            <div class="h-60"><canvas id="chart-regions"></canvas></div>
        </section>
    </div>

    {{-- Queues --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold text-ink">Antrean Verifikasi Bisnis</h2>
                <a href="{{ route('admin.businesses.index') }}" class="text-xs font-semibold text-olive hover:underline">Lihat Semua</a>
            </div>
            @if($pendingBusinesses->isEmpty())
                <p class="text-sm text-muted py-4">Tidak ada bisnis yang menunggu verifikasi saat ini.</p>
            @else
                <div class="divide-y divide-border">
                    @foreach($pendingBusinesses as $b)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-semibold text-ink">{{ $b->name }}</p>
                                <p class="text-xs text-muted">{{ $b->owner?->name }} &bull; {{ $b->statusLabel() }}</p>
                            </div>
                            <a href="{{ route('admin.businesses.show', $b) }}" class="btn-outline text-xs py-1.5 px-3">Tinjau</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold text-ink">Pengajuan Potensi Lokal</h2>
                <a href="{{ route('admin.submissions.index') }}" class="text-xs font-semibold text-olive hover:underline">Lihat Semua</a>
            </div>
            @if($pendingSubmissions->isEmpty())
                <p class="text-sm text-muted py-4">Belum ada pengajuan potensi baru.</p>
            @else
                <div class="divide-y divide-border">
                    @foreach($pendingSubmissions as $s)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-semibold text-ink">{{ $s->title }}</p>
                                <p class="text-xs text-muted">{{ $s->user?->name }} &bull; {{ $s->statusLabel() }}</p>
                            </div>
                            <a href="{{ route('admin.submissions.show', $s) }}" class="btn-outline text-xs py-1.5 px-3">Periksa</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.Chart) return;
        const charts = @json($charts);

        new window.Chart(document.getElementById('chart-user-growth'), {
            type: 'line',
            data: {
                labels: charts.user_growth.labels,
                datasets: [{
                    label: 'Pendaftar Baru',
                    data: charts.user_growth.data,
                    borderColor: '#596747',
                    backgroundColor: 'rgba(89, 103, 71, 0.15)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });

        new window.Chart(document.getElementById('chart-categories'), {
            type: 'doughnut',
            data: {
                labels: charts.categories.labels,
                datasets: [{
                    data: charts.categories.data,
                    backgroundColor: ['#596747', '#B47A45', '#252820', '#8C9B76', '#D4A574', '#77776D'],
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });

        new window.Chart(document.getElementById('chart-regions'), {
            type: 'bar',
            data: {
                labels: charts.regions.labels,
                datasets: [{
                    label: 'Bisnis Terbit',
                    data: charts.regions.data,
                    backgroundColor: '#B47A45',
                    borderRadius: 6,
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
    });
</script>
@endpush
