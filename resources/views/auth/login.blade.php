@extends('layouts.guest')

@section('title', 'Masuk | RANUSA')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-3xl font-bold text-ink">Selamat Datang Kembali</h2>
        <p class="mt-1.5 text-sm text-muted">Masuk untuk mengelola usaha lokal, ulasan, atau pengajuan potensi daerah Anda.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com" class="input-heritage">
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-sm font-semibold text-ink">Kata Sandi</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-olive hover:text-gold">Lupa kata sandi?</a>
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="input-heritage">
        </div>

        <label class="inline-flex items-center gap-2.5 text-sm text-ink cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-border text-olive focus:ring-olive">
            <span>Ingat sesi saya</span>
        </label>

        <button type="submit" class="btn-primary w-full">Masuk ke RANUSA</button>
    </form>

    <p class="text-sm text-center text-muted">
        Belum memiliki akun?
        <a href="{{ route('register') }}" class="font-semibold text-olive hover:text-gold">Daftar sekarang</a>
    </p>
</div>
@endsection
