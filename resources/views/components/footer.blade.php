<footer class="bg-ink text-cream mt-16 border-t border-ink">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/ranusa-icon.png') }}" alt="Logo RANUSA" class="w-10 h-10 object-contain shrink-0">
                    <div>
                        <span class="font-display text-2xl font-bold tracking-wide block leading-none">RANUSA</span>
                        <span class="text-[10px] font-semibold tracking-widest uppercase text-cream/65">Jelajahi Potensi Negeri</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-cream/80 max-w-md">
                    Platform kurasi digital yang menghubungkan masyarakat dengan UMKM lokal, kuliner tradisional, destinasi wisata, dan hidden gems daerah di Indonesia.
                </p>
                <p class="text-xs text-cream/60">
                    Dikembangkan untuk TECHCOMFEST 2026-2027.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h2 class="font-display text-base font-semibold text-cream">Eksplorasi</h2>
                <ul class="space-y-2 text-sm text-cream/75">
                    <li><a href="{{ route('explore.index') }}" class="hover:text-gold transition-colors">Semua Potensi Daerah</a></li>
                    <li><a href="{{ route('explore.index', ['type' => 'culinary']) }}" class="hover:text-gold transition-colors">Kuliner Tradisional</a></li>
                    <li><a href="{{ route('explore.index', ['type' => 'umkm']) }}" class="hover:text-gold transition-colors">UMKM & Kriya Lokal</a></li>
                    <li><a href="{{ route('hidden-gems.index') }}" class="hover:text-gold transition-colors">Koleksi Hidden Gems</a></li>
                    <li><a href="{{ route('map.index') }}" class="hover:text-gold transition-colors">Peta Interaktif Nusantara</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h2 class="font-display text-base font-semibold text-cream">Partisipasi Daerah</h2>
                <ul class="space-y-2 text-sm text-cream/75">
                    @auth
                        <li><a href="{{ route(auth()->user()->dashboardRouteName()) }}" class="hover:text-gold transition-colors">Dashboard Akun Anda</a></li>
                        @if(auth()->user()->isUser())
                            <li><a href="{{ route('user.submissions.create') }}" class="hover:text-gold transition-colors">Ajukan Potensi Lokal Baru</a></li>
                        @elseif(auth()->user()->isOwner())
                            <li><a href="{{ route('owner.businesses.create') }}" class="hover:text-gold transition-colors">Daftarkan Usaha Baru</a></li>
                        @else
                            <li><a href="{{ route('admin.submissions.index') }}" class="hover:text-gold transition-colors">Panel Verifikasi Pengajuan</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('register') }}" class="hover:text-gold transition-colors">Daftarkan UMKM atau Destinasi</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-gold transition-colors">Masuk ke Akun RANUSA</a></li>
                    @endauth
                </ul>
                <p class="text-xs text-cream/60 pt-2">
                    Kontak kurasi: {{ \App\Models\SiteSetting::getValue('contact_email', 'halo@ranusa.id') }}
                </p>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-cream/60">
            <p>&copy; {{ date('Y') }} RANUSA. Seluruh hak cipta dilindungi.</p>
            <p>Identitas Visual: Modern Indonesian Heritage</p>
        </div>
    </div>
</footer>
