<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') &bull; @yield('title') | RANUSA</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ranusa-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink antialiased min-h-screen flex items-center justify-center p-6">
    <main class="max-w-lg w-full heritage-card p-8 sm:p-10 text-center space-y-5">
        <span class="inline-flex items-center px-3 py-1 rounded-full bg-gold-soft text-gold-dark text-xs font-bold tracking-widest uppercase">
            RANUSA &bull; Kode @yield('code')
        </span>
        <h1 class="font-display text-3xl sm:text-4xl font-bold text-ink leading-tight">@yield('title')</h1>
        <p class="text-sm text-muted leading-relaxed">@yield('message')</p>
        <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
            <a href="{{ url('/') }}" class="btn-primary text-sm">Kembali ke Beranda</a>
            <a href="{{ url('/jelajahi') }}" class="btn-outline text-sm">Jelajahi Potensi Lokal</a>
        </div>
    </main>
</body>
</html>
