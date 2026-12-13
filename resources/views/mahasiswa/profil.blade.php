@extends('layouts.app')

@section('title', 'Profil Mahasiswa')
@section('heading', 'Profil Akun')

@section('content')
    <div class="max-w-2xl bg-white border border-slate-100 rounded-2xl p-7 shadow-sm">
        <div class="space-y-4 pb-6 border-b">
            @foreach ([
                'Nama' => auth()->user()->name,
                'Email' => auth()->user()->email,
                'NIM' => $profile->nim ?? '-',
                'Program Studi' => $profile->prodi ?? '-',
                'Kelas' => $profile->kelas ?? '-',
                'Angkatan' => $profile->angkatan ?? '-',
                'Alamat' => $profile->alamat ?? '-',
            ] as $k => $v)
                <div class="border-b last:border-0 pb-3">
                    <p class="text-xs text-slate-400">{{ $k }}</p>
                    <p class="font-semibold mt-1">{{ $v }}</p>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="pt-6 space-y-4">
            @csrf
            @method('PUT')
            <h2 class="font-bold text-[#163172]">Ubah Profil & Password</h2>

            <div class="grid sm:grid-cols-2 gap-4">
                <label class="block text-sm font-semibold">Nama Lengkap
                    <input name="nama" value="{{ old('nama', auth()->user()->name) }}" required class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
                <label class="block text-sm font-semibold">Kelas
                    <input name="kelas" value="{{ old('kelas', $profile->kelas ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
                <label class="block text-sm font-semibold sm:col-span-2">Alamat
                    <input name="alamat" value="{{ old('alamat', $profile->alamat ?? '') }}" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
                <label class="block text-sm font-semibold sm:col-span-2">Password Baru
                    <input type="password" name="password" minlength="4" placeholder="Kosongkan jika tidak ingin mengganti password" class="mt-2 w-full rounded-xl border border-slate-200 p-3">
                </label>
            </div>

            <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold px-6 py-3 text-sm">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
