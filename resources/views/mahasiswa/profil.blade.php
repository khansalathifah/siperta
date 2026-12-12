@extends('layouts.app')

@section('title', 'Profil Mahasiswa')
@section('heading', 'Profil Akun')

@section('content')
    <div class="max-w-2xl bg-white border rounded-2xl p-7">
        <div class="space-y-5">
            @foreach ([
                'Nama' => auth()->user()->name,
                'Email' => auth()->user()->email,
                'NIM' => $profile->nim ?? '-',
                'Program Studi' => $profile->prodi ?? '-',
                'Kelas' => $profile->kelas ?? '-',
                'Angkatan' => $profile->angkatan ?? '-',
                'Alamat' => $profile->alamat ?? '-',
            ] as $k => $v)
                <div class="border-b pb-3">
                    <p class="text-xs text-slate-400">{{ $k }}</p>
                    <p class="font-semibold mt-1">{{ $v }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection