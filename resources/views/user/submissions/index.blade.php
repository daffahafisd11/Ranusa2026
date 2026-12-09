@extends('layouts.dashboard')

@section('title', 'Pengajuan Potensi Lokal | RANUSA')
@section('page_title', 'Pengajuan Potensi Lokal')
@section('page_subtitle', 'Usulkan UMKM, kuliner, atau hidden gem daerah Anda untuk diverifikasi oleh kurator.')

@section('header_actions')
    <a href="{{ route('user.submissions.create') }}" class="btn-primary text-sm">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Buat Pengajuan Baru
    </a>
@endsection

@section('content')
@if($submissions->isEmpty())
    <div class="heritage-card p-12 text-center space-y-3">
        <h2 class="font-display text-xl font-bold text-ink">Belum Ada Pengajuan</h2>
        <p class="text-sm text-muted">Kenali potensi tersembunyi di daerah Anda? Ajukan sekarang agar dapat dipublikasikan di RANUSA.</p>
        <a href="{{ route('user.submissions.create') }}" class="btn-primary text-sm">Ajukan Potensi Lokal</a>
    </div>
@else
    <div class="heritage-card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-soft border-b border-border text-xs uppercase tracking-wider text-muted">
                <tr>
                    <th class="px-5 py-3.5">Potensi Lokal</th>
                    <th class="px-5 py-3.5">Kategori & Wilayah</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($submissions as $sub)
                    <tr class="hover:bg-cream-soft/50">
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $sub->title }}</p>
                            @if($sub->is_hidden_gem)
                                <span class="text-[11px] font-semibold text-gold">Diajukan sebagai Hidden Gem</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-muted">
                            {{ $sub->category?->name }}<br>
                            <span class="text-xs">{{ $sub->region?->name }}</span>
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-md bg-cream text-xs font-semibold text-olive">{{ $sub->statusLabel() }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs text-muted">{{ $sub->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-5 py-4 text-right space-x-2">
                            <a href="{{ route('user.submissions.show', $sub) }}" class="text-xs font-semibold text-olive hover:underline">Detail</a>
                            @can('update', $sub)
                                <a href="{{ route('user.submissions.edit', $sub) }}" class="text-xs font-semibold text-gold hover:underline">Revisi</a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">
        {{ $submissions->links() }}
    </div>
@endif
@endsection
