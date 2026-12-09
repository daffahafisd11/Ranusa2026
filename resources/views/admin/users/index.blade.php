@extends('layouts.dashboard')

@section('title', 'Pengguna & Owner | Admin RANUSA')
@section('page_title', 'Manajemen Pengguna & Pemilik Usaha')
@section('page_subtitle', 'Kelola peran akun serta status aktivasi pengguna RANUSA.')

@section('content')
<div class="space-y-6">
    <form method="GET" action="{{ route('admin.users.index') }}" class="heritage-card p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau email..." class="input-heritage">
        <select name="role" class="input-heritage max-w-xs">
            <option value="">Semua Role</option>
            <option value="user" @selected($role === 'user')>User (Penjelajah)</option>
            <option value="owner" @selected($role === 'owner')>Owner (Pemilik Usaha)</option>
            <option value="admin" @selected($role === 'admin')>Admin</option>
        </select>
        <button type="submit" class="btn-primary text-sm shrink-0">Filter</button>
    </form>

    <div class="heritage-card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-cream-soft border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3.5">Pengguna</th>
                    <th class="px-5 py-3.5">Role</th>
                    <th class="px-5 py-3.5">Aktivitas</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach($users as $u)
                    <tr>
                        <td class="px-5 py-4">
                            <p class="font-semibold text-ink">{{ $u->name }}</p>
                            <p class="text-xs text-muted">{{ $u->email }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="role" class="px-2.5 py-1.5 rounded border border-border text-xs bg-white" @disabled($u->id === auth()->id())>
                                    <option value="user" @selected($u->role === 'user')>user</option>
                                    <option value="owner" @selected($u->role === 'owner')>owner</option>
                                    <option value="admin" @selected($u->role === 'admin')>admin</option>
                                </select>
                                @if($u->id !== auth()->id())
                                    <button type="submit" class="text-xs font-semibold text-olive hover:underline">Ubah</button>
                                @endif
                            </form>
                        </td>
                        <td class="px-5 py-4 text-xs text-muted">
                            Bisnis: {{ $u->businesses_count }} &bull; Ulasan: {{ $u->reviews_count }} &bull; Ajuan: {{ $u->submissions_count }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $u->is_active ? 'bg-olive-soft text-olive' : 'bg-red-100 text-red-700' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-4 text-right">
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}">
                                    @csrf
                                    <button type="submit" class="btn-outline text-xs py-1.5 px-3">
                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-muted">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
