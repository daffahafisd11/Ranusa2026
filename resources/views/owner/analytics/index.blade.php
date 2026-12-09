@extends('layouts.dashboard')

@section('title', 'Analitik Usaha | RANUSA')
@section('page_title', 'Analitik Performa Usaha')
@section('page_subtitle', 'Statistik nyata kunjungan profil, klik WhatsApp, klik lokasi, dan ulasan pengunjung.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('owner.analytics.index') }}" class="heritage-card p-4 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <select name="business_id" class="input-heritage max-w-md">
            <option value="">Semua Usaha Saya</option>
            @foreach($businesses as $b)
                <option value="{{ $b->id }}" @selected($selectedBusinessId === $b->id)>{{ $b->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-primary text-sm shrink-0">Tampilkan Data</button>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase text-muted">Total Profile Views</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ number_format($summary['total_views']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase text-muted">Total Klik WhatsApp</p>
            <p class="font-display text-3xl font-bold text-olive mt-2">{{ number_format($summary['whatsapp_clicks']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase text-muted">Total Klik Lokasi</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ number_format($summary['location_clicks']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase text-muted">Rating & Ulasan</p>
            <p class="font-display text-3xl font-bold text-gold mt-2">{{ number_format($summary['avg_rating'], 1) }} <span class="text-sm font-sans text-muted font-normal">({{ $summary['total_reviews'] }})</span></p>
        </div>
    </div>

    <section class="heritage-card p-6 space-y-4">
        <h2 class="font-display text-xl font-bold text-ink">Tren Interaksi Harian (14 Hari Terakhir)</h2>
        <div class="h-80">
            <canvas id="owner-analytics-chart"></canvas>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('owner-analytics-chart');
        if (!ctx || !window.Chart) return;

        const chartData = @json($chart);
        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartData.labels,
                datasets: [
                    {
                        label: 'Profile Views',
                        data: chartData.views,
                        backgroundColor: '#596747',
                        borderRadius: 6,
                    },
                    {
                        label: 'Klik WhatsApp',
                        data: chartData.whatsapp,
                        backgroundColor: '#B47A45',
                        borderRadius: 6,
                    },
                    {
                        label: 'Klik Lokasi',
                        data: chartData.location,
                        backgroundColor: '#252820',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    });
</script>
@endpush
