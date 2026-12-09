<header class="sticky top-0 z-40 bg-cream/95 backdrop-blur-sm border-b border-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-18 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('images/ranusa-icon.png') }}" alt="Logo RANUSA" class="w-10 h-10 object-contain shrink-0">
                <div>
                    <span class="font-display text-xl font-bold tracking-wide text-ink block leading-none">RANUSA</span>
                    <span class="text-[10px] font-semibold tracking-widest uppercase text-muted">Jelajahi Potensi Negeri</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-medium" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-olive font-semibold' : 'text-ink hover:text-olive' }} transition-colors">Beranda</a>
                <a href="{{ route('explore.index') }}" class="{{ request()->routeIs('explore.*') ? 'text-olive font-semibold' : 'text-ink hover:text-olive' }} transition-colors">Jelajahi Potensi</a>
                <a href="{{ route('hidden-gems.index') }}" class="{{ request()->routeIs('hidden-gems.*') ? 'text-olive font-semibold' : 'text-ink hover:text-olive' }} transition-colors">Hidden Gems</a>
                <a href="{{ route('map.index') }}" class="{{ request()->routeIs('map.*') ? 'text-olive font-semibold' : 'text-ink hover:text-olive' }} transition-colors">Peta Interaktif</a>
            </nav>

            <div class="hidden md:flex items-center gap-3 shrink-0">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn-outline text-sm py-2 px-4">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-olive"></i>
                        <span>Dashboard</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-primary text-sm py-2 px-4">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-ink hover:text-olive px-3 py-2.5">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm py-2 px-4">Daftar Akun</a>
                @endauth
            </div>

            <button type="button" id="mobile-nav-toggle" class="md:hidden p-2.5 rounded-lg border border-border bg-white text-ink" aria-expanded="false" aria-controls="mobile-nav-menu" aria-label="Buka navigasi">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    <div id="mobile-nav-menu" class="hidden md:hidden border-t border-border bg-white px-4 py-4 space-y-2">
        <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('home') ? 'bg-olive-soft text-olive font-semibold' : 'text-ink' }}">Beranda</a>
        <a href="{{ route('explore.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('explore.*') ? 'bg-olive-soft text-olive font-semibold' : 'text-ink' }}">Jelajahi Potensi</a>
        <a href="{{ route('hidden-gems.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('hidden-gems.*') ? 'bg-olive-soft text-olive font-semibold' : 'text-ink' }}">Hidden Gems</a>
        <a href="{{ route('map.index') }}" class="block px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('map.*') ? 'bg-olive-soft text-olive font-semibold' : 'text-ink' }}">Peta Interaktif</a>

        <div class="pt-3 border-t border-border flex flex-col gap-2">
            @auth
                <a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="btn-outline w-full text-sm">Buka Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-primary w-full text-sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-outline w-full text-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary w-full text-sm">Daftar Akun</a>
            @endauth
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('mobile-nav-toggle');
        const menu = document.getElementById('mobile-nav-menu');
        btn?.addEventListener('click', () => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            menu?.classList.toggle('hidden');
        });
    });
</script>
