<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk ke RANUSA')</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ranusa-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink antialiased min-h-screen flex flex-col">
    <div class="flex-1 grid grid-cols-1 lg:grid-cols-12 min-h-screen">
        <aside class="hidden lg:flex lg:col-span-5 bg-ink text-cream p-12 flex-col justify-between relative overflow-hidden">
            <img src="{{ asset('images/hero-nusantara.svg') }}" alt="Ilustrasi Nusantara RANUSA" class="absolute inset-0 w-full h-full object-cover opacity-35 pointer-events-none">
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <img src="{{ asset('images/ranusa-icon.png') }}" alt="Logo RANUSA" class="w-11 h-11 object-contain shrink-0">
                    <div>
                        <span class="font-display text-2xl font-bold tracking-wide text-cream">RANUSA</span>
                        <p class="text-xs text-cream/70 tracking-wider uppercase">Jelajahi Potensi Negeri</p>
                    </div>
                </a>
            </div>
            <div class="relative z-10 space-y-5 max-w-md">
                <span class="inline-block px-3 py-1 rounded-md bg-olive/80 text-cream text-xs font-semibold tracking-wide">TECHCOMFEST 2026-2027</span>
                <h1 class="font-display text-4xl leading-tight font-semibold text-cream">
                    Menjaga Warisan, Menggerakkan Ekonomi Daerah.
                </h1>
                <p class="text-sm leading-relaxed text-cream/80">
                    Terhubung dengan pelaku UMKM lokal, penjaga resep kuliner tradisional, pengelola desa wisata, dan penjelajah hidden gems dari berbagai penjuru Indonesia.
                </p>
            </div>
            <div class="relative z-10 text-xs text-cream/65">
                &copy; {{ date('Y') }} RANUSA Indonesia. Modern Indonesian Heritage Platform.
            </div>
        </aside>

        <main class="lg:col-span-7 flex flex-col justify-center px-6 py-10 sm:px-12 lg:px-16 bg-cream">
            <div class="w-full max-w-md mx-auto">
                <div class="lg:hidden mb-8 flex items-center justify-between">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                        <img src="{{ asset('images/ranusa-icon.png') }}" alt="Logo RANUSA" class="w-9 h-9 object-contain shrink-0">
                        <span class="font-display text-xl font-bold text-ink">RANUSA</span>
                    </a>
                    <a href="{{ route('home') }}" class="text-sm font-medium text-olive hover:underline">Kembali ke Beranda</a>
                </div>

                <x-flash-alerts />
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
