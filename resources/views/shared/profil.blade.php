@extends('layouts.app')
@section('title', 'Profil Akun | SIPERTA')
@section('heading', 'Profil Akun')
@section('content')
<div class="max-w-3xl bg-white border border-slate-100 rounded-2xl p-7 shadow-sm">
    <div class="flex items-center gap-4 pb-6 border-b">
        <div class="w-14 h-14 rounded-2xl bg-[#D6E4F0] text-[#163172] grid place-items-center text-2xl font-extrabold">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <h2 class="text-xl font-extrabold text-[#163172]">{{ auth()->user()->name }}</h2>
            <p class="text-sm text-slate-500">{{ auth()->user()->email }}</p>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5 pt-6 pb-6 border-b">
        @foreach(['Role' => ucfirst($role), 'Nama' => auth()->user()->name, 'Email / Username' => auth()->user()->email] as $label => $value)
            <div>
                <p class="text-xs uppercase tracking-wider text-slate-400">{{ $label }}</p>
                <p class="font-semibold text-slate-700 mt-1">{{ $value }}</p>
            </div>
        @endforeach

        @if($profile)
            @foreach((array)$profile as $key => $value)
                @if(!in_array($key, ['id', 'user_id', 'created_at', 'updated_at']))
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-400">{{ ucfirst(str_replace('_', ' ', $key)) }}</p>
                        <p class="font-semibold text-slate-700 mt-1">
                            {{ is_bool($value) ? ($value ? 'Aktif' : 'Tidak aktif') : ($value ?? '-') }}
                        </p>
                    </div>
                @endif
            @endforeach
        @endif
    </div>

    <form method="POST" action="{{ route('akun.profil.update') }}" class="pt-6 space-y-4">
        @csrf
        @method('PUT')
        <h3 class="font-bold text-[#163172]">Ubah Profil & Password</h3>
        <div class="grid sm:grid-cols-2 gap-4">
            <label class="block text-sm font-semibold">Nama Lengkap
                <input name="nama" value="{{ old('nama', auth()->user()->name) }}" required class="mt-2 w-full rounded-xl border border-slate-200 p-3">
            </label>
            <label class="block text-sm font-semibold">Password Baru
                <input type="password" name="password" minlength="4" placeholder="Kosongkan jika tidak diubah" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
            </label>
            @if($role === 'dosen')
                <label class="block text-sm font-semibold">Jabatan
                    <input name="jabatan" value="{{ old('jabatan', $profile->jabatan ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
                <label class="block text-sm font-semibold">Riwayat Pendidikan
                    <input name="riwayat_pendidikan" value="{{ old('riwayat_pendidikan', $profile->riwayat_pendidikan ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
            @elseif($role === 'mahasiswa')
                <label class="block text-sm font-semibold">Kelas
                    <input name="kelas" value="{{ old('kelas', $profile->kelas ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
                <label class="block text-sm font-semibold">Alamat
                    <input name="alamat" value="{{ old('alamat', $profile->alamat ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
            @endif
        </div>
        <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold px-6 py-3 text-sm">Simpan Perubahan Profil</button>
    </form>
</div>
@endsection
