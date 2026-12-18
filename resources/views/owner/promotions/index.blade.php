@extends('layouts.dashboard')

@section('title', 'Promosi | RANUSA')
@section('page_title', 'Promosi')
@section('page_subtitle', 'Tingkatkan jangkauan usaha Anda dengan Homepage Spotlight, Badge Sponsored, dan Analitik Lanjutan.')

@section('content')
<div class="space-y-8">
    {{-- Free vs Premium Comparison --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="heritage-card p-6 space-y-3">
            <span class="px-2.5 py-1 rounded bg-cream text-xs font-bold text-ink">FREE OWNER (Gratis Selamanya)</span>
            <h2 class="font-display text-xl font-bold text-ink">Fitur Dasar Lengkap</h2>
            <ul class="text-sm text-muted space-y-1.5 list-disc list-inside">
                <li>Profil usaha, deskripsi, alamat, WhatsApp, dan jam operasional</li>
                <li>Maksimal 5 foto galeri dan 10 produk/menu</li>
                <li>Muncul di pencarian organik Explore dan Peta Interaktif</li>
                <li>Terima ulasan, rating, serta balas ulasan pengunjung</li>
            </ul>
        </div>

        <div class="heritage-card p-6 space-y-3 border-gold/50 bg-gold-soft/30">
            <span class="px-2.5 py-1 rounded bg-gold text-white text-xs font-bold">PREMIUM PROMOTION</span>
            <h2 class="font-display text-xl font-bold text-ink">Fitur Lebih Lengkap</h2>
            <ul class="text-sm text-ink/90 space-y-1.5 list-disc list-inside">
                <li>Penempatan Homepage Spotlight dan Featured Badge (label Sponsored)</li>
                <li>Banner kampanye promo, diskon, dan syarat ketentuan khusus</li>
                <li>Analitik lanjutan: profil views, klik WhatsApp, dan klik lokasi</li>
            </ul>
        </div>
    </div>

    {{-- Purchase Promotion Form --}}
    <section class="heritage-card p-6 sm:p-8 space-y-6">
        <div>
            <h2 class="font-display text-2xl font-bold text-ink">Beli Paket Promosi</h2>
            <p class="text-sm text-muted">Pilih usaha yang sudah disetujui, paket promosi, dan metode pembayaran QRIS.</p>
        </div>

        @if($approvedBusinesses->isEmpty())
            <div class="p-6 rounded-xl bg-cream-soft border border-border text-sm text-muted">
                Anda belum memiliki usaha berstatus <strong>Disetujui</strong>. Pastikan usaha Anda telah diverifikasi Admin terlebih dahulu.
            </div>
        @else
            <form method="POST" action="{{ route('owner.promotions.checkout') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach($packages as $pkg)
                        <label class="cursor-pointer rounded-xl border border-border bg-white p-5 flex flex-col justify-between gap-4 has-[:checked]:border-gold has-[:checked]:bg-gold-soft/40">
                            <div class="space-y-2">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-display text-lg font-bold text-ink">{{ $pkg->name }}</span>
                                    <input type="radio" name="promotion_package_id" value="{{ $pkg->id }}" @checked($loop->first) class="mt-1 text-gold focus:ring-gold">
                                </div>
                                <p class="font-display text-2xl font-bold text-olive">{{ $pkg->formattedPrice() }}</p>
                                <p class="text-xs text-muted">Aktif {{ $pkg->duration_days }} hari &bull; {{ $pkg->max_photos }} foto &bull; {{ $pkg->max_products }} produk</p>
                                <p class="text-xs text-ink/85 leading-relaxed">{{ $pkg->description }}</p>
                            </div>
                        </label>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="business_id" class="block text-sm font-semibold text-ink mb-1.5">Pilih Usaha</label>
                        <select id="business_id" name="business_id" required class="input-heritage">
                            @foreach($approvedBusinesses as $b)
                                <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->region?->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="gateway_display" class="block text-sm font-semibold text-ink mb-1.5">Metode Pembayaran</label>
                        @php
                            $activeGateway = ($midtransConfigured && $midtransIsProduction) ? 'midtrans_qris' : 'qris_manual';
                        @endphp
                        <input type="hidden" name="gateway" value="{{ $activeGateway }}">
                        <div id="gateway_display" class="input-heritage bg-cream-soft flex items-center justify-between font-semibold text-ink">
                            <span>QRIS</span>
                            <span class="text-xs font-medium text-olive">Sesuai Nominal Paket</span>
                        </div>
                        <p class="mt-1.5 text-xs text-muted">
                            Pembayaran menggunakan barcode QRIS resmi sesuai nominal exact paket yang dipilih.
                        </p>
                    </div>

                    <div>
                        <label for="title" class="block text-sm font-semibold text-ink mb-1.5">Judul Kampanye Promo (Opsional)</label>
                        <input id="title" type="text" name="title" placeholder="Contoh: Promo Spesial Akhir Pekan" class="input-heritage">
                    </div>

                    <div>
                        <label for="discount_text" class="block text-sm font-semibold text-ink mb-1.5">Info Diskon / Penawaran (Opsional)</label>
                        <input id="discount_text" type="text" name="discount_text" placeholder="Contoh: Diskon 15% untuk pengunjung RANUSA" class="input-heritage">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="terms_conditions" class="block text-sm font-semibold text-ink mb-1.5">Syarat & Ketentuan Promo (Opsional)</label>
                        <input id="terms_conditions" type="text" name="terms_conditions" placeholder="Contoh: Berlaku Senin - Jumat, tunjukkan halaman RANUSA." class="input-heritage">
                    </div>
                </div>

                <button type="submit" class="btn-accent">Lanjutkan ke Pembayaran QRIS</button>
            </form>
        @endif
    </section>

    {{-- Active Promotions & Transactions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="heritage-card p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-ink">Status Promosi</h2>
            @if($promotions->isEmpty())
                <p class="text-sm text-muted">Belum ada riwayat promosi aktif.</p>
            @else
                <div class="divide-y divide-border">
                    @foreach($promotions as $promo)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-semibold text-ink">
                                    {{ $promo->business?->name ?? 'Usaha telah dihapus' }}
                                    @if($promo->business?->trashed())
                                        <span class="text-[11px] font-normal text-muted">(Usaha dihapus)</span>
                                    @endif
                                </p>
                                <p class="text-xs text-muted">{{ $promo->package?->name ?? 'Paket Promosi' }} &bull; Sisa {{ $promo->remainingDays() }} hari</p>
                            </div>
                            <span class="px-2.5 py-1 rounded bg-olive-soft text-olive text-xs font-semibold uppercase">{{ $promo->status }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="heritage-card p-6 space-y-4">
            <h2 class="font-display text-xl font-bold text-ink">Riwayat Transaksi</h2>
            @if($transactions->isEmpty())
                <p class="text-sm text-muted">Belum ada transaksi pembayaran.</p>
            @else
                <div class="divide-y divide-border">
                    @foreach($transactions as $tx)
                        <div class="py-3 flex items-center justify-between gap-3 text-sm">
                            <div class="min-w-0">
                                <p class="font-semibold text-ink truncate">{{ $tx->order_id }}</p>
                                <p class="text-xs text-muted">
                                    {{ $tx->formattedAmount() }} &bull;
                                    {{ $tx->gatewayLabel() }}
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="px-2 py-0.5 rounded bg-cream text-xs font-semibold">{{ $tx->statusLabel() }}</span>
                                <a href="{{ route('owner.transactions.show', $tx) }}" class="text-xs font-semibold text-olive hover:underline">Buka</a>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="pt-2">{{ $transactions->links() }}</div>
            @endif
        </section>
    </div>
</div>
@endsection
