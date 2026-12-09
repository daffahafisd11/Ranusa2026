@extends('layouts.dashboard')

@section('title', 'Owner Dashboard | RANUSA')
@section('page_title', 'Dashboard Pemilik Usaha')
@section('page_subtitle', 'Pantau performa profil usaha, interaksi pengunjung, dan status promosi Anda.')

@section('header_actions')
    <a href="{{ route('owner.businesses.create') }}" class="btn-primary text-sm">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Daftarkan Usaha
    </a>
@endsection

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Kunjungan Profil</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ number_format($summary['total_views']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Klik WhatsApp</p>
            <p class="font-display text-3xl font-bold text-olive mt-2">{{ number_format($summary['whatsapp_clicks']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Klik Lokasi</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ number_format($summary['location_clicks']) }}</p>
        </div>
        <div class="heritage-card p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Rata-rata Rating</p>
            <p class="font-display text-3xl font-bold text-gold mt-2">{{ number_format($summary['avg_rating'], 1) }}</p>
            <p class="text-[11px] text-muted">{{ $summary['total_reviews'] }} ulasan</p>
        </div>
        <div class="heritage-card p-5 col-span-2 lg:col-span-1">
            <p class="text-xs font-semibold uppercase tracking-wider text-muted">Promosi Aktif</p>
            <p class="font-display text-3xl font-bold text-ink mt-2">{{ $summary['active_promotions'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-8 heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-xl font-bold text-ink">Kunjungan & Klik Pelanggan (14 Hari Terakhir)</h2>
                    <p class="text-xs text-muted">Data interaksi nyata pengunjung dari halaman publik RANUSA.</p>
                </div>
                <a href="{{ route('owner.analytics.index') }}" class="text-xs font-semibold text-olive hover:text-gold">Analitik Lengkap</a>
            </div>
            <div class="h-72">
                <canvas id="owner-dashboard-chart"></canvas>
            </div>
        </section>

        <section class="lg:col-span-4 heritage-card p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-xl font-bold text-ink">Usaha Terdaftar</h2>
                <a href="{{ route('owner.businesses.index') }}" class="text-xs font-semibold text-olive hover:text-gold">Kelola</a>
            </div>

            @if($businesses->isEmpty())
                <div class="py-8 text-center text-sm text-muted space-y-3">
                    <p>Anda belum mendaftarkan usaha lokal.</p>
                    <a href="{{ route('owner.businesses.create') }}" class="btn-primary text-xs py-2 px-4">Tambah Usaha Pertama</a>
                </div>
            @else
                <div class="divide-y divide-border">
                    @foreach($businesses as $b)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <a href="{{ route('owner.businesses.edit', $b) }}" class="font-semibold text-sm text-ink hover:text-olive truncate block">{{ $b->name }}</a>
                                <p class="text-xs text-muted">{{ $b->statusLabel() }} &bull; {{ $b->hasActivePromotion() ? 'Premium Aktif' : 'Paket Gratis' }}</p>
                            </div>
                            <a href="{{ route('owner.businesses.edit', $b) }}" class="btn-outline text-xs py-1.5 px-3 shrink-0">Kelola</a>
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
        const ctx = document.getElementById('owner-dashboard-chart');
        if (!ctx || !window.Chart) return;

        const data = @json($chart);
        new window.Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Kunjungan Profil',
                        data: data.views,
                        borderColor: '#596747',
                        backgroundColor: 'rgba(89, 103, 71, 0.12)',
                        tension: 0.3,
                        fill: true,
                    },
                    {
                        label: 'Klik WhatsApp',
                        data: data.whatsapp,
                        borderColor: '#B47A45',
                        backgroundColor: 'transparent',
                        tension: 0.3,
                    },
                    {
                        label: 'Klik Lokasi',
                        data: data.location,
                        borderColor: '#252820',
                        borderDash: [4, 4],
                        backgroundColor: 'transparent',
                        tension: 0.3,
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
