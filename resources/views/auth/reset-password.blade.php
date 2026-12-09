@extends('layouts.guest')

@section('title', 'Kata Sandi Baru | RANUSA')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-3xl font-bold text-ink">Buat Kata Sandi Baru</h2>
        <p class="mt-1.5 text-sm text-muted">Tentukan kata sandi baru yang kuat untuk keamanan akun RANUSA Anda.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required class="input-heritage">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Kata Sandi Baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="input-heritage">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Kata Sandi Baru</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input-heritage">
        </div>

        <button type="submit" class="btn-primary w-full">Simpan Kata Sandi Baru</button>
    </form>
</div>
@endsection
