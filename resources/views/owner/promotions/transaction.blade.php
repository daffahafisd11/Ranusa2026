@extends('layouts.dashboard')

@section('title', 'Detail Transaksi Promosi | RANUSA')
@section('page_title', 'Transaksi ' . $transaction->order_id)
@section('page_subtitle', 'Selesaikan pembayaran QRIS untuk mengaktifkan promosi usaha Anda.')

@section('content')
@php
    $isDirectMidtransQris = $transaction->payment_gateway === \App\Models\Transaction::GATEWAY_MIDTRANS_QRIS && ! empty($transaction->qris_url);
    $currentMidtransProd = (bool) config('midtrans.is_production', false);
    $manualQrisAssetUrl = asset($transaction->qris_url ?: 'images/qris-dbi-tech.jpg');
    $qrisZoomImageUrl = $isDirectMidtransQris ? $transaction->qris_url : $manualQrisAssetUrl;
    $qrisZoomTitle = $isDirectMidtransQris
        ? 'QRIS Otomatis Midtrans (' . ($currentMidtransProd ? 'Production' : 'Sandbox') . ')'
        : 'QRIS DBI TECH';
    $qrisZoomSubtitle = $isDirectMidtransQris
        ? 'Order ID: ' . $transaction->order_id . ' • Nominal: ' . $transaction->formattedAmount()
        : 'NMID: ID1026525633438 • Nominal: ' . $transaction->formattedAmount();
@endphp
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <section class="lg:col-span-7 heritage-card p-6 sm:p-8 space-y-6">
        @if($transaction->is_simulation)
            <div class="rounded-xl border border-gold/50 bg-gold-soft p-4 text-xs text-gold-dark flex items-start gap-3">
                <i data-lucide="flask-conical" class="w-5 h-5 shrink-0 mt-0.5"></i>
                <div>
                    <strong class="block uppercase tracking-wider">Mode Simulasi Pembayaran (Demonstrasi Kompetisi)</strong>
                    Transaksi ini bukan transaksi uang sungguhan dan tercatat terpisah dari pembayaran Midtrans resmi pada laporan analitik.
                </div>
            </div>
        @endif

        <div class="flex items-center justify-between border-b border-border pb-4">
            <div>
                <p class="text-xs text-muted uppercase tracking-wider">Order ID</p>
                <p class="font-mono text-base font-bold text-ink">{{ $transaction->order_id }}</p>
            </div>
            <span class="px-3 py-1 rounded-md {{ $transaction->isPaid() ? 'bg-olive text-white' : 'bg-cream text-ink' }} text-xs font-bold">
                {{ $transaction->statusLabel() }}
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs text-muted">Usaha Dipromosikan</dt>
                <dd class="font-semibold text-ink mt-0.5">{{ $transaction->business?->name ?? 'Usaha telah dihapus' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Paket Promosi</dt>
                <dd class="font-semibold text-ink mt-0.5">{{ $transaction->package->name }} ({{ $transaction->package->duration_days }} hari)</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Nominal Tagihan</dt>
                <dd class="font-display text-2xl font-bold text-olive mt-0.5">{{ $transaction->formattedAmount() }}</dd>
            </div>
            <div>
                <dt class="text-xs text-muted">Metode Pembayaran</dt>
                <dd class="font-semibold text-ink mt-0.5">{{ $transaction->gatewayLabel() }}</dd>
            </div>
        </dl>

        @if($transaction->isPending() || $transaction->isWaitingVerification())
            @if($transaction->is_simulation)
                <div class="rounded-2xl border border-border bg-cream-soft p-6 space-y-5 text-center">
                    <button type="button" onclick="openQrisZoom()" class="mx-auto max-w-[240px] bg-white border border-border hover:border-gold rounded-xl p-3 space-y-2 shadow-sm block group transition-colors">
                        <img src="{{ asset('images/qris-dbi-tech.jpg') }}" alt="QRIS DBI TECH (Simulasi)" class="w-full h-auto rounded-lg">
                        <span class="block text-[10px] font-bold tracking-widest uppercase text-gold-dark group-hover:underline">Klik untuk Perbesar QRIS</span>
                    </button>
                    <p class="text-xs text-muted max-w-md mx-auto">
                        Pilih hasil simulasi di bawah ini untuk menguji alur aktivasi promosi atau skenario kegagalan pembayaran secara langsung.
                    </p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <form method="POST" action="{{ route('owner.transactions.simulate', $transaction) }}">
                            @csrf
                            <input type="hidden" name="outcome" value="paid">
                            <button type="submit" class="btn-primary text-sm">Simulasikan Bayar Sukses (QRIS)</button>
                        </form>
                        <form method="POST" action="{{ route('owner.transactions.simulate', $transaction) }}">
                            @csrf
                            <input type="hidden" name="outcome" value="expired">
                            <button type="submit" class="btn-outline text-sm">Simulasikan Kedaluwarsa</button>
                        </form>
                        <form method="POST" action="{{ route('owner.transactions.simulate', $transaction) }}">
                            @csrf
                            <input type="hidden" name="outcome" value="failed">
                            <button type="submit" class="btn-outline text-sm text-red-700">Simulasikan Gagal</button>
                        </form>
                    </div>
                </div>
            @elseif($transaction->payment_gateway === \App\Models\Transaction::GATEWAY_QRIS_MANUAL)
                <div class="rounded-2xl border border-border bg-cream-soft p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                        <div class="sm:col-span-5 space-y-2">
                            <button type="button" onclick="openQrisZoom()" class="w-full bg-white border border-border hover:border-olive rounded-xl p-3 shadow-sm block group transition-colors" aria-label="Perbesar QRIS DBI TECH">
                                <img src="{{ $manualQrisAssetUrl }}" alt="QRIS DBI TECH {{ $transaction->formattedAmount() }} NMID ID1026525633438" class="w-full h-auto rounded-lg">
                                <span class="mt-2 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-olive group-hover:text-gold">
                                    <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                                    Klik untuk Perbesar QRIS
                                </span>
                            </button>
                        </div>
                        <div class="sm:col-span-7 space-y-3 text-sm">
                            <span class="inline-block px-2.5 py-1 rounded bg-olive text-white text-xs font-semibold">QRIS Resmi DBI TECH</span>
                            <h3 class="font-display text-xl font-bold text-ink">Scan &amp; Bayar {{ $transaction->formattedAmount() }}</h3>
                            <p class="text-xs text-muted leading-relaxed">
                                Buka aplikasi DANA, GoPay, OVO, atau m-banking berlogo QRIS, scan kode di samping (NMID: <strong class="text-ink">ID1026525633438</strong>), masukkan nominal tepat sesuai tagihan <strong class="text-ink">{{ $transaction->formattedAmount() }}</strong>, lalu unggah bukti pembayaran di bawah ini.
                            </p>
                            <div class="flex flex-wrap gap-2 pt-1">
                                <button type="button" onclick="openQrisZoom()" class="btn-primary text-xs py-2 px-3.5">
                                    <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
                                    Perbesar QRIS
                                </button>
                                <button type="button" onclick="copyTextValue(this, '{{ $transaction->amount }}', 'Nominal Tersalin')" class="btn-outline text-xs py-2 px-3.5">
                                    Salin Nominal ({{ $transaction->amount }})
                                </button>
                                <a href="{{ $manualQrisAssetUrl }}" download="QRIS-DBI-TECH-{{ $transaction->amount }}-{{ $transaction->order_id }}.jpg" class="btn-outline text-xs py-2 px-3.5">
                                    Unduh QRIS
                                </a>
                            </div>
                        </div>
                    </div>

                    @if($transaction->payment_proof)
                        <div class="rounded-xl border border-olive/30 bg-olive-soft p-4 space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-olive uppercase">Bukti Pembayaran Terunggah (Menunggu Konfirmasi Admin)</p>
                                <span class="text-[11px] text-olive">Halaman otomatis aktif begitu dikonfirmasi</span>
                            </div>
                            <img src="{{ asset('storage/' . $transaction->payment_proof) }}" alt="Bukti Pembayaran" class="max-h-56 rounded-lg border border-border">
                        </div>
                    @endif

                    <form method="POST" action="{{ route('owner.transactions.upload-proof', $transaction) }}" enctype="multipart/form-data" class="pt-4 border-t border-border space-y-3">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Nama Pengirim / Pemilik Rekening</label>
                            <input type="text" name="sender_name" value="{{ old('sender_name', $transaction->payload_snapshot['sender_name'] ?? auth()->user()->name) }}" class="input-heritage text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-ink mb-1">Unggah Bukti Pembayaran QRIS (JPG/PNG/WebP, maks. 3MB)</label>
                            <input type="file" name="payment_proof" required accept=".jpg,.jpeg,.png,.webp" class="text-xs text-muted w-full">
                        </div>
                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="btn-primary text-sm">
                                {{ $transaction->payment_proof ? 'Perbarui Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                            </button>
                            @if(! empty($adminWhatsappUrl))
                                <a href="{{ $adminWhatsappUrl }}" target="_blank" rel="noopener" class="btn-outline text-sm border-olive text-olive hover:bg-olive-soft">
                                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                                    Konfirmasi via WhatsApp Admin
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            @else
                @php
                    $tokenIsProd = $transaction->payload_snapshot['midtrans_is_production'] ?? null;
                    $snapModeMismatch = $tokenIsProd !== null && (bool) $tokenIsProd !== $currentMidtransProd;
                @endphp
                <div class="p-6 rounded-2xl bg-cream-soft border border-border space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-olive-soft text-olive text-xs font-semibold">
                            Mode Aktif: {{ $currentMidtransProd ? 'Midtrans Production (Real-Time)' : 'Midtrans Sandbox (Uji Coba)' }}
                        </span>
                        @if($snapModeMismatch)
                            <span class="text-xs font-semibold text-red-700">Sesi dibuat pada mode berbeda — klik "Buat QRIS Baru"</span>
                        @endif
                    </div>

                    @if($isDirectMidtransQris && ! $snapModeMismatch)
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center">
                            <div class="sm:col-span-5 space-y-2">
                                <button type="button" onclick="openQrisZoom()" class="w-full bg-white border border-border hover:border-olive rounded-xl p-3 shadow-sm block group transition-colors relative" aria-label="Perbesar QRIS Pembayaran">
                                    @if(! $currentMidtransProd)
                                        <span class="block mb-2 px-2 py-0.5 rounded bg-gold-soft text-gold-dark text-[10px] font-bold uppercase tracking-wider">Sandbox Test (Pakai Simulator)</span>
                                    @endif
                                    <img src="{{ $transaction->qris_url }}" alt="QRIS Pembayaran {{ $transaction->order_id }}" class="w-full h-auto rounded-lg">
                                    <span class="mt-2 inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-olive group-hover:text-gold">
                                        <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i>
                                        Klik untuk Perbesar QRIS
                                    </span>
                                </button>
                            </div>
                            <div class="sm:col-span-7 space-y-3 text-sm">
                                <span class="inline-block px-2.5 py-1 rounded bg-olive text-white text-xs font-semibold">
                                    QRIS Otomatis Real-Time
                                </span>
                                <h3 class="font-display text-xl font-bold text-ink">Scan &amp; Bayar {{ $transaction->formattedAmount() }}</h3>
                                <p class="text-xs text-muted leading-relaxed">
                                    QRIS dinamis ini langsung terhubung ke payment gateway Midtrans dengan nominal tepat <strong class="text-ink">{{ $transaction->formattedAmount() }}</strong>. Setelah dibayar, halaman ini otomatis memeriksa status setiap 3 detik dan langsung mengaktifkan promosi Anda.
                                </p>
                                @if($transaction->expired_at)
                                    <p class="text-xs text-muted">
                                        Berlaku hingga: <strong class="text-ink">{{ $transaction->expired_at->translatedFormat('d M Y H:i') }}</strong>
                                    </p>
                                @endif
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <button type="button" onclick="openQrisZoom()" class="btn-primary text-xs py-2 px-3.5">
                                        <i data-lucide="maximize-2" class="w-3.5 h-3.5"></i>
                                        Perbesar QRIS
                                    </button>
                                    <a href="{{ $transaction->qris_url }}" target="_blank" rel="noopener" class="btn-outline text-xs py-2 px-3.5">
                                        Buka Gambar QR
                                    </a>
                                    <button type="button" onclick="copyQrisImageUrl(this)" data-qris-url="{{ $transaction->qris_url }}" class="btn-outline text-xs py-2 px-3.5">
                                        Salin URL QR
                                    </button>
                                </div>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-ink">Klik <strong>Buat QRIS di Halaman Ini</strong> untuk menampilkan QRIS dinamis langsung di website, atau gunakan tombol Midtrans di bawah.</p>
                    @endif

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if(! $isDirectMidtransQris && $transaction->snap_token)
                            <button type="button" id="pay-midtrans-btn" class="btn-accent" @disabled($snapModeMismatch)>Bayar Sekarang dengan Midtrans</button>
                            @if($transaction->snap_redirect_url && ! $snapModeMismatch)
                                <a href="{{ $transaction->snap_redirect_url }}" target="_blank" rel="noopener" class="btn-outline text-xs py-2.5 px-4">Buka di Tab Baru</a>
                            @endif
                        @endif
                        <form method="POST" action="{{ route('owner.transactions.refresh-midtrans', $transaction) }}">
                            @csrf
                            <button type="submit" class="btn-outline text-xs py-2.5 px-4">{{ $isDirectMidtransQris ? 'Buat QRIS Baru' : 'Buat QRIS di Halaman Ini' }}</button>
                        </form>
                        <span id="auto-poll-indicator" class="text-xs text-muted">Menunggu pembayaran otomatis...</span>
                    </div>

                    @if(! $currentMidtransProd)
                        <div class="rounded-lg border border-gold/40 bg-gold-soft/50 p-3.5 text-xs text-ink space-y-2">
                            <p class="font-semibold text-gold-dark">Mode Sandbox (Uji Coba — Belum Bisa Discan HP Asli):</p>
                            <p class="text-muted leading-relaxed">
                                Selama akun Midtrans Production belum menyelesaikan <strong>Verifikasi Usaha</strong>, QRIS Sandbox ini <strong>akan ditolak jika discan memakai DANA/GoPay/m-banking HP asli</strong>. Untuk menguji pembayaran otomatis sampai Lunas: salin URL gambar QR di bawah ini, lalu buka Simulator QRIS Midtrans dan tempel di kolom <em>QR Code Image Url</em>.
                            </p>
                            @if($isDirectMidtransQris)
                                <input id="qris-url-preview" type="text" readonly value="{{ $transaction->qris_url }}" onclick="this.select()" class="input-heritage text-[11px] font-mono py-1.5 bg-white">
                            @endif
                            <a href="https://simulator.sandbox.midtrans.com/v2/qris/index" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 font-semibold text-olive hover:underline">
                                Buka Simulator QRIS Midtrans (Langsung) &rarr;
                            </a>
                        </div>
                    @endif

                    <form id="midtrans-sync-form" method="POST" action="{{ route('owner.transactions.sync-status', $transaction) }}" class="text-xs text-muted">
                        @csrf
                        Atau periksa langsung sekarang:
                        <button type="submit" class="font-semibold text-olive hover:underline">Periksa ulang status</button>
                    </form>
                </div>
            @endif
        @elseif($transaction->isPaid() && $transaction->promotion)
            <div class="rounded-xl border border-olive/30 bg-olive-soft p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm font-bold text-olive">Bukti Pembayaran Lunas &amp; Promosi Aktif</p>
                    @if($transaction->paid_at)
                        <span class="text-xs text-olive font-medium">Lunas pada {{ $transaction->paid_at->translatedFormat('d M Y H:i') }}</span>
                    @endif
                </div>
                <p class="text-sm text-ink">
                    Masa berlaku: {{ $transaction->promotion->starts_at?->translatedFormat('d M Y') }} s/d {{ $transaction->promotion->ends_at?->translatedFormat('d M Y') }}.
                </p>
                <div class="flex flex-wrap gap-2 pt-1 print:hidden">
                    @if($transaction->business && ! $transaction->business->trashed())
                        <a href="{{ route('businesses.show', $transaction->business->slug) }}" class="btn-primary text-xs py-2">Lihat Badge Sponsored di Halaman Bisnis</a>
                    @endif
                    <button type="button" onclick="window.print()" class="btn-outline text-xs py-2 bg-white">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        Cetak / Simpan Bukti Lunas
                    </button>
                </div>
            </div>
        @endif
    </section>

    <aside class="lg:col-span-5 heritage-card p-6 space-y-4 h-fit">
        <h2 class="font-display text-lg font-bold text-ink">Log Notifikasi Pembayaran</h2>
        @if($transaction->paymentNotifications->isEmpty())
            <p class="text-xs text-muted">Belum ada callback webhook / notifikasi pembayaran yang diterima.</p>
        @else
            <div class="space-y-3">
                @foreach($transaction->paymentNotifications as $notif)
                    <div class="p-3 rounded-lg bg-cream-soft border border-border text-xs space-y-1">
                        <div class="flex items-center justify-between font-semibold">
                            <span class="text-ink">{{ $notif->transaction_status }}</span>
                            <span class="{{ $notif->is_signature_valid ? 'text-olive' : 'text-red-700' }}">
                                {{ $notif->is_signature_valid ? 'Signature Valid' : 'Signature Invalid' }}
                            </span>
                        </div>
                        <p class="text-muted">{{ $notif->payment_type }} &bull; {{ $notif->created_at->translatedFormat('d M Y H:i') }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </aside>
</div>

{{-- Modal Perbesar QRIS --}}
<div id="qris-zoom-modal" class="fixed inset-0 z-50 hidden bg-ink/80 p-4 flex items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="qris-zoom-title">
    <div class="bg-white rounded-2xl border border-border max-w-md w-full p-6 space-y-4 shadow-2xl relative">
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 id="qris-zoom-title" class="font-display text-lg font-bold text-ink">{{ $qrisZoomTitle }}</h2>
                <p class="text-xs text-muted">{{ $qrisZoomSubtitle }}</p>
            </div>
            <button type="button" onclick="closeQrisZoom()" class="p-2 rounded-lg border border-border text-ink hover:bg-cream" aria-label="Tutup perbesaran QRIS">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="bg-cream-soft rounded-xl p-3 border border-border">
            <img src="{{ $qrisZoomImageUrl }}" alt="{{ $qrisZoomTitle }}" class="w-full h-auto rounded-lg">
        </div>
        <div class="flex items-center justify-between gap-3">
            @if($isDirectMidtransQris)
                <a href="{{ $qrisZoomImageUrl }}" target="_blank" rel="noopener" class="btn-outline text-xs py-2 flex-1">Buka Gambar QRIS</a>
            @else
                <a href="{{ $qrisZoomImageUrl }}" download="QRIS-DBI-TECH-{{ $transaction->order_id }}.jpg" class="btn-outline text-xs py-2 flex-1">Unduh Gambar QRIS</a>
            @endif
            <button type="button" onclick="closeQrisZoom()" class="btn-primary text-xs py-2 flex-1">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openQrisZoom() {
        const modal = document.getElementById('qris-zoom-modal');
        if (!modal) return;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeQrisZoom() {
        const modal = document.getElementById('qris-zoom-modal');
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    async function copyTextValue(btn, value, doneText = 'Tersalin') {
        if (!value) return;
        const original = btn.textContent;
        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(value);
            } else {
                const temp = document.createElement('textarea');
                temp.value = value;
                temp.style.position = 'fixed';
                temp.style.opacity = '0';
                document.body.appendChild(temp);
                temp.select();
                document.execCommand('copy');
                document.body.removeChild(temp);
            }
            btn.textContent = doneText;
            setTimeout(() => { btn.textContent = original; }, 2000);
        } catch (err) {
            // Clipboard fallback unavailable
        }
    }

    async function copyQrisImageUrl(btn) {
        const url = btn?.dataset?.qrisUrl;
        await copyTextValue(btn, url, 'URL QR Tersalin');
    }

    document.getElementById('qris-zoom-modal')?.addEventListener('click', (e) => {
        if (e.target.id === 'qris-zoom-modal') closeQrisZoom();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeQrisZoom();
    });

    @if(($transaction->isPending() || $transaction->isWaitingVerification()) && ! $transaction->is_simulation)
    (function startAutoStatusPolling() {
        const statusUrl = @json(route('owner.transactions.status', $transaction));
        let stopped = false;

        const poll = async () => {
            if (stopped) return;
            try {
                const res = await fetch(statusUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.is_paid) {
                    stopped = true;
                    window.location.reload();
                }
            } catch (err) {
                // Ignore transient polling failures
            }
        };

        setInterval(poll, 3000);
    })();
    @endif
</script>
@if(! $transaction->is_simulation && $transaction->snap_token)
<script src="{{ config('midtrans.snap_url') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-midtrans-btn')?.addEventListener('click', function () {
        if (!window.snap) {
            alert('Midtrans Snap script gagal dimuat. Periksa koneksi atau MIDTRANS_CLIENT_KEY.');
            return;
        }
        window.snap.pay(@json($transaction->snap_token), {
            onSuccess: function () { document.getElementById('midtrans-sync-form')?.submit(); },
            onPending: function () { window.location.reload(); },
            onError: function () { alert('Pembayaran gagal diproses oleh Midtrans.'); }
        });
    });
</script>
@endif
@endpush
