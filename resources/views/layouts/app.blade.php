<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RANUSA | Eksplorasi Potensi Daerah Indonesia')</title>
    <meta name="description" content="@yield('meta_description', 'Platform digital kurasi UMKM lokal, kuliner tradisional, destinasi wisata, dan hidden gems Indonesia.')">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/ranusa-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-cream text-ink antialiased flex flex-col min-h-screen">
    <x-navbar />

    <main class="flex-1">
        <x-flash-alerts />
        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')
</body>
</html>
