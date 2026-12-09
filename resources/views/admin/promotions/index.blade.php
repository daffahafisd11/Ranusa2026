@extends('layouts.dashboard')

@section('title', 'Promosi & Transaksi | Admin RANUSA')
@section('page_title', 'Promosi Aktif & Riwayat Transaksi')
@section('page_subtitle', 'Pantau transaksi Midtrans QRIS dan transaksi Payment Simulation secara terpisah.')

@section('header_actions')
    <form method="POST" action="{{ route('admin.promotions.expire-check') }}">
        @csrf
        <button type="submit" class="btn-outline text-sm">Perbarui Promosi Kedaluwarsa</button>
    </form>
@endsection

@section('content')
<div class="space-y-8">
    @if(($waitingVerificationCount ?? 0) > 0)
        <div class="rounded-xl border border-gold/50 bg-gold-soft p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="text-sm text-ink">
                <strong class="text-gold-dark">{{ $waitingVerificationCount }} pembayaran QRIS DBI TECH</strong> menunggu verifikasi Admin setelah bukti bayar diunggah.
            </div>
            <a href="{{ route('admin.promotions.index', ['gateway' => 'qris_manual']) }}" class="btn-primary text-xs py-2 px-3.5">Filter Antrean QRIS DBI TECH</a>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.promotions.index') }}" class="heritage-card p-4 flex flex-wrap gap-3 items-center">
        <select name="gateway" class="input-heritage max-w-xs">
            <option value="">Semua Sumber Pembayaran</option>
            <option value="midtrans" @selected($gatewayFilter === 'midtrans')>Midtrans QRIS Resmi</option>
            <option value="qris_manual" @selected($gatewayFilter === 'qris_manual')>QRIS DBI TECH (Verifikasi Admin)</option>
            <option value="simulation" @selected($gatewayFilter === 'simulation')>Mode Simulasi Kompetisi</option>
        </select>
        <button type="submit" class="btn-primary text-sm">Filter Transaksi</button>
    </form>

    <section class="heritage-card overflow-x-auto">
        <div class="px-5 py-4 border-b border-border">
            <h2 class="font-display text-lg font-bold text-ink">Riwayat Transaksi</h2>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-soft border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3">Order ID</th>
                    <th class="px-5 py-3">Owner & Bisnis</th>
                    <th class="px-5 py-3">Nominal</th>
                    <th class="px-5 py-3">Sumber</th>
                    <th class="px-5 py-3">Status & Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-5 py-3.5 font-mono text-xs">{{ $tx->order_id }}</td>
                        <td class="px-5 py-3.5">{{ $tx->user?->name }}<br><span class="text-xs text-muted">{{ $tx->business?->name }}</span></td>
                        <td class="px-5 py-3.5 font-semibold">
                            {{ $tx->formattedAmount() }}
                            @if(! empty($tx->payload_snapshot['unique_code']))
                                <span class="block text-[11px] font-normal text-muted">Kode unik: +Rp{{ number_format((int) $tx->payload_snapshot['unique_code'], 0, ',', '.') }}</span>
                            @endif
                            @if(! empty($tx->payload_snapshot['sender_name']))
                                <span class="block text-[11px] font-normal text-muted">Pengirim: {{ $tx->payload_snapshot['sender_name'] }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $tx->is_simulation ? 'bg-gold-soft text-gold-dark' : 'bg-olive-soft text-olive' }}">
                                {{ $tx->gatewayLabel() }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 space-y-2">
                            <span class="block font-medium">{{ $tx->statusLabel() }}</span>
                            @if($tx->payment_proof)
                                <a href="{{ asset('storage/' . $tx->payment_proof) }}" target="_blank" class="inline-block text-xs font-semibold text-olive underline">Lihat Bukti Bayar</a>
                            @endif
                            @if($tx->payment_gateway === \App\Models\Transaction::GATEWAY_QRIS_MANUAL && ! $tx->isPaid())
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    <form method="POST" action="{{ route('admin.transactions.verify', $tx) }}">
                                        @csrf
                                        <input type="hidden" name="decision" value="approve">
                                        <button type="submit" class="px-2.5 py-1 rounded bg-olive text-white text-xs font-semibold">Konfirmasi Lunas</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.transactions.verify', $tx) }}">
                                        @csrf
                                        <input type="hidden" name="decision" value="reject">
                                        <button type="submit" class="px-2.5 py-1 rounded border border-red-300 text-red-700 text-xs font-semibold">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-8 text-center text-muted">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
    <div>{{ $transactions->links() }}</div>

    <section class="heritage-card p-6 space-y-3">
        <h2 class="font-display text-lg font-bold text-ink">Log Callback Webhook Terbaru</h2>
        @if($notifications->isEmpty())
            <p class="text-xs text-muted">Belum ada notifikasi webhook yang masuk.</p>
        @else
            <div class="divide-y divide-border text-xs">
                @foreach($notifications as $n)
                    <div class="py-2.5 flex items-center justify-between">
                        <span><strong>{{ $n->order_id }}</strong> &bull; {{ $n->transaction_status }} ({{ $n->payment_type }})</span>
                        <span class="{{ $n->is_signature_valid ? 'text-olive font-semibold' : 'text-red-700 font-semibold' }}">
                            {{ $n->is_signature_valid ? 'Signature Valid' : 'Signature Ditolak' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
