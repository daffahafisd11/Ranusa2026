<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard | RANUSA')</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ranusa-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-cream text-ink antialiased min-h-screen flex">
    @php
        $user = auth()->user();
        $roleLabel = match ($user->role) {
            'admin' => 'Administrator',
            'owner' => 'Pemilik Usaha',
            default => 'Penjelajah',
        };
    @endphp

    {{-- Desktop & Mobile Sidebar --}}
    <div id="dashboard-backdrop" class="fixed inset-0 bg-ink/40 z-30 hidden lg:hidden" aria-hidden="true"></div>

    <aside id="dashboard-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-border transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-transform duration-200 flex flex-col shrink-0">
        <div class="h-18 px-6 border-b border-border flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/ranusa-icon.png') }}" alt="Logo RANUSA" class="w-9 h-9 object-contain shrink-0">
                <div>
                    <span class="font-display text-xl font-bold text-ink leading-none block">RANUSA</span>
                    <span class="text-[11px] font-semibold text-gold uppercase tracking-wider">{{ $roleLabel }}</span>
                </div>
            </a>
            <button type="button" id="sidebar-close" class="lg:hidden p-2 rounded-lg text-muted hover:text-ink" aria-label="Tutup menu">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1 text-sm" aria-label="Navigasi Dashboard">
            @if($user->isAdmin())
                @php
                    $navPendingBiz = \App\Models\Business::query()->whereIn('status', [\App\Models\Business::STATUS_PENDING, \App\Models\Business::STATUS_UNDER_REVIEW, \App\Models\Business::STATUS_DELETION_REQUESTED])->count();
                    $navPendingSubs = \App\Models\Submission::query()->whereIn('status', [\App\Models\Submission::STATUS_PENDING, \App\Models\Submission::STATUS_UNDER_REVIEW])->count();
                    $navWaitingQris = \App\Models\Transaction::query()->where('payment_gateway', \App\Models\Transaction::GATEWAY_QRIS_MANUAL)->where('status', \App\Models\Transaction::STATUS_WAITING_VERIFICATION)->count();
                @endphp
                <p class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted">Ringkasan & Kurasi</p>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard Admin
                </a>
                <a href="{{ route('admin.businesses.index') }}" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.businesses.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <span class="flex items-center gap-3"><i data-lucide="store" class="w-4 h-4"></i> Kelola Bisnis</span>
                    @if($navPendingBiz > 0)<span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.businesses.*') ? 'bg-white text-olive' : 'bg-gold-soft text-gold-dark' }}">{{ $navPendingBiz }}</span>@endif
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.submissions.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <span class="flex items-center gap-3"><i data-lucide="file-check-2" class="w-4 h-4"></i> Verifikasi Pengajuan</span>
                    @if($navPendingSubs > 0)<span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.submissions.*') ? 'bg-white text-olive' : 'bg-gold-soft text-gold-dark' }}">{{ $navPendingSubs }}</span>@endif
                </a>
                <a href="{{ route('admin.reviews.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.reviews.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="message-square-warning" class="w-4 h-4"></i> Moderasi Ulasan
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="flag" class="w-4 h-4"></i> Laporan Pengguna
                </a>

                <p class="px-3 pt-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted">Master & Monetisasi</p>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.users.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="users" class="w-4 h-4"></i> Pengguna & Owner
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.categories.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="tags" class="w-4 h-4"></i> Kategori
                </a>
                <a href="{{ route('admin.regions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.regions.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="map-pinned" class="w-4 h-4"></i> Wilayah Daerah
                </a>
                <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.packages.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="sparkles" class="w-4 h-4"></i> Paket Promosi
                </a>
                <a href="{{ route('admin.promotions.index') }}" class="flex items-center justify-between gap-2 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.promotions.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <span class="flex items-center gap-3"><i data-lucide="megaphone" class="w-4 h-4"></i> Promosi & Transaksi</span>
                    @if($navWaitingQris > 0)<span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ request()->routeIs('admin.promotions.*') ? 'bg-white text-olive' : 'bg-red-100 text-red-700' }}">{{ $navWaitingQris }}</span>@endif
                </a>
                <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('admin.settings.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i> Pengaturan Situs
                </a>
            @elseif($user->isOwner())
                <p class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted">Panel Pemilik Usaha</p>
                <a href="{{ route('owner.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('owner.dashboard') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Ringkasan Usaha
                </a>
                <a href="{{ route('owner.businesses.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('owner.businesses.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="store" class="w-4 h-4"></i> Usaha Saya
                </a>
                <a href="{{ route('owner.reviews.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('owner.reviews.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="star" class="w-4 h-4"></i> Ulasan & Balasan
                </a>
                <a href="{{ route('owner.promotions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('owner.promotions.*') || request()->routeIs('owner.transactions.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="award" class="w-4 h-4"></i> Promosi & QRIS
                </a>
                <a href="{{ route('owner.analytics.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('owner.analytics.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Analitik Performa
                </a>
            @else
                <p class="px-3 pt-1 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted">Akun Penjelajah</p>
                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('user.dashboard') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="compass" class="w-4 h-4"></i> Beranda Saya
                </a>
                <a href="{{ route('user.bookmarks.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('user.bookmarks.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="bookmark" class="w-4 h-4"></i> Tempat Tersimpan
                </a>
                <a href="{{ route('user.reviews.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('user.reviews.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="message-circle" class="w-4 h-4"></i> Riwayat Ulasan
                </a>
                <a href="{{ route('user.submissions.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('user.submissions.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                    <i data-lucide="send" class="w-4 h-4"></i> Ajukan Potensi Lokal
                </a>
            @endif

            <p class="px-3 pt-4 pb-2 text-[11px] font-semibold uppercase tracking-wider text-muted">Umum</p>
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium {{ request()->routeIs('profile.*') ? 'bg-olive text-white' : 'text-ink hover:bg-cream' }}">
                <i data-lucide="user-cog" class="w-4 h-4"></i> Pengaturan Profil
            </a>
            <a href="{{ route('explore.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium text-ink hover:bg-cream">
                <i data-lucide="globe" class="w-4 h-4"></i> Lihat Situs Publik
            </a>
        </nav>

        <div class="p-4 border-t border-border bg-cream-soft">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-ink truncate">{{ $user->name }}</p>
                    <p class="text-xs text-muted truncate">{{ $user->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 rounded-lg border border-border bg-white text-ink hover:border-red-400 hover:text-red-700" title="Keluar" aria-label="Keluar dari akun">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-18 bg-white border-b border-border px-4 sm:px-8 flex items-center justify-between gap-4 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" id="sidebar-open" class="lg:hidden p-2.5 rounded-lg border border-border text-ink" aria-label="Buka menu">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="font-display text-xl sm:text-2xl font-semibold text-ink truncate">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <p class="text-xs sm:text-sm text-muted truncate">@yield('page_subtitle')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                @yield('header_actions')
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            <x-flash-alerts />
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sidebar = document.getElementById('dashboard-sidebar');
            const backdrop = document.getElementById('dashboard-backdrop');
            const openBtn = document.getElementById('sidebar-open');
            const closeBtn = document.getElementById('sidebar-close');

            const toggle = (open) => {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
            };

            openBtn?.addEventListener('click', () => toggle(true));
            closeBtn?.addEventListener('click', () => toggle(false));
            backdrop?.addEventListener('click', () => toggle(false));
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') toggle(false);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
