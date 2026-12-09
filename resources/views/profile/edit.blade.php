@extends('layouts.dashboard')

@section('title', 'Pengaturan Profil | RANUSA')
@section('page_title', 'Pengaturan Profil')
@section('page_subtitle', 'Perbarui informasi akun dan keamanan kata sandi Anda.')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <section class="heritage-card p-6 space-y-5">
        <div>
            <h2 class="font-display text-xl font-semibold text-ink">Informasi Pribadi</h2>
            <p class="text-sm text-muted">Data ini digunakan pada ulasan, pengajuan, atau profil usaha Anda.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-4">
                @if($user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full object-cover border border-border">
                @else
                    <div class="w-16 h-16 rounded-full bg-olive text-white font-display font-bold text-xl flex items-center justify-center">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
                <div class="flex-1">
                    <label for="avatar" class="block text-sm font-semibold text-ink mb-1">Foto Profil (JPG/PNG/WebP, maks. 2MB)</label>
                    <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="text-sm text-muted file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-olive-soft file:text-olive file:font-semibold">
                </div>
            </div>

            <div>
                <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-heritage">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-ink mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-heritage">
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-ink mb-1.5">Nomor Telepon / WhatsApp</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input-heritage">
            </div>

            <div>
                <label for="bio" class="block text-sm font-semibold text-ink mb-1.5">Biodata Singkat</label>
                <textarea id="bio" name="bio" rows="3" class="input-heritage">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <button type="submit" class="btn-primary">Simpan Perubahan Profil</button>
        </form>
    </section>

    <section class="heritage-card p-6 space-y-5 h-fit">
        <div>
            <h2 class="font-display text-xl font-semibold text-ink">Keamanan Kata Sandi</h2>
            <p class="text-sm text-muted">Gunakan kata sandi yang unik dan minimal 8 karakter.</p>
        </div>

        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-semibold text-ink mb-1.5">Kata Sandi Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required class="input-heritage">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-ink mb-1.5">Kata Sandi Baru</label>
                <input id="password" type="password" name="password" required class="input-heritage">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-ink mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="input-heritage">
            </div>

            <button type="submit" class="btn-accent">Perbarui Kata Sandi</button>
        </form>
    </section>
</div>
@endsection
