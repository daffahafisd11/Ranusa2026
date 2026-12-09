@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi | RANUSA')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-3xl font-bold text-ink">Atur Ulang Kata Sandi</h2>
        <p class="mt-1.5 text-sm text-muted">Masukkan email terdaftar untuk menerima tautan pemulihan kata sandi Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" class="input-heritage">
        </div>

        <button type="submit" class="btn-primary w-full">Kirim Tautan Pemulihan</button>
    </form>

    <p class="text-sm text-center text-muted">
        <a href="{{ route('login') }}" class="font-semibold text-olive hover:text-gold">Kembali ke halaman masuk</a>
    </p>
</div>
@endsection
