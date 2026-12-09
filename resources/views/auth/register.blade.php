@extends('layouts.guest')

@section('title', 'Daftar Akun | RANUSA')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="font-display text-3xl font-bold text-ink">Buat Akun RANUSA</h2>
        <p class="mt-1.5 text-sm text-muted">Pilih peran Anda untuk mulai menjelajah atau mempromosikan potensi daerah.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <span class="block text-sm font-semibold text-ink mb-2">Jenis Akun</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <label class="cursor-pointer rounded-xl border border-border bg-white p-3.5 flex items-start gap-3 has-[:checked]:border-olive has-[:checked]:bg-olive-soft">
                    <input type="radio" name="role" value="user" {{ old('role', 'user') === 'user' ? 'checked' : '' }} class="mt-1 text-olive focus:ring-olive">
                    <div>
                        <span class="text-sm font-semibold text-ink block">Penjelajah (User)</span>
                        <span class="text-xs text-muted">Simpan tempat, tulis ulasan, dan ajukan potensi lokal.</span>
                    </div>
                </label>

                <label class="cursor-pointer rounded-xl border border-border bg-white p-3.5 flex items-start gap-3 has-[:checked]:border-olive has-[:checked]:bg-olive-soft">
                    <input type="radio" name="role" value="owner" {{ old('role') === 'owner' ? 'checked' : '' }} class="mt-1 text-olive focus:ring-olive">
                    <div>
                        <span class="text-sm font-semibold text-ink block">Pemilik Usaha (Owner)</span>
                        <span class="text-xs text-muted">Daftarkan UMKM, kelola produk, dan pantau analitik.</span>
                    </div>
                </label>
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Nama lengkap Anda" class="input-heritage">
        </div>

        <div>
            <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Alamat Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com" class="input-heritage">
        </div>

        <div>
            <label for="phone" class="block text-sm font-semibold text-ink mb-1.5">Nomor WhatsApp (Opsional)</label>
            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx" class="input-heritage">
        </div>

        <div>
            <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="input-heritage">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi" class="input-heritage">
        </div>

        <button type="submit" class="btn-primary w-full">Buat Akun Sekarang</button>
    </form>

    <p class="text-sm text-center text-muted">
        Sudah memiliki akun?
        <a href="{{ route('login') }}" class="font-semibold text-olive hover:text-gold">Masuk di sini</a>
    </p>
</div>
@endsection
