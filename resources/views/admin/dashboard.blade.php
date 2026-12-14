@extends('layouts.app')

@section('title', 'Dashboard Admin | SIPERTA')
@section('heading', 'Dashboard Admin')

@section('content')
    <div class="mb-8">
        <p class="text-slate-500">
            Selamat datang kembali, {{ auth()->user()->name }}. Berikut ringkasan SIPERTA hari ini.
        </p>
    </div>

    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach ([
            ['Total Pengajuan', $total, '▤'],
            ['Dalam Proses', $proses, '◷'],
            ['Selesai', $selesai, '✓'],
            ['Mahasiswa', $mahasiswa, '♙'],
        ] as $c)
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100">
                <div class="flex justify-between text-sm text-slate-500">
                    <span>{{ $c[0] }}</span>
                    <span class="text-[#1E56A0] text-xl">{{ $c[2] }}</span>
                </div>
                <p class="mt-4 text-3xl font-extrabold text-[#163172]">{{ $c[1] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid sm:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 uppercase font-bold">Total Dosen</p>
                <p class="text-2xl font-extrabold text-[#163172] mt-1">{{ $dosen }}</p>
            </div>
            <a href="{{ route('admin.data', 'dosen') }}" class="text-sm font-semibold text-[#1E56A0]">Kelola dosen →</a>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-xs text-slate-400 uppercase font-bold">Total Mata Kuliah</p>
                <p class="text-2xl font-extrabold text-[#163172] mt-1">{{ $matkul }}</p>
            </div>
            <a href="{{ route('admin.data', 'matakuliah') }}" class="text-sm font-semibold text-[#1E56A0]">Kelola mata kuliah →</a>
        </div>
    </div>

    <div class="mt-8 bg-white rounded-2xl p-6 border border-slate-100">
        <div class="flex justify-between items-center mb-5">
            <h2 class="font-bold text-[#163172]">Pengajuan Terbaru</h2>
            <a class="text-sm font-semibold text-[#1E56A0]" href="{{ route('admin.pengajuan') }}">
                Lihat semua →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-slate-400 border-b">
                    <tr>
                        <th class="py-3 text-left">Kode</th>
                        <th class="text-left">Mahasiswa</th>
                        <th class="text-left">Mata Kuliah</th>
                        <th class="text-left">Tanggal</th>
                        <th class="text-left">Status</th>
                        <th class="text-left">Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latest as $x)
                        <tr class="border-b last:border-0">
                            <td class="py-4 font-mono text-xs text-[#1E56A0] font-bold">{{ $x->kode_pengajuan ?? '-' }}</td>
                            <td class="py-4 font-semibold">{{ $x->nama_mahasiswa }}</td>
                            <td>{{ $x->nama_matkul }}</td>
                            <td>{{ $x->tanggal_pengajuan }}</td>
                            <td>{{ $x->status }}</td>
                            <td>@include('shared.progress-bar', ['status' => $x->status, 'compact' => true])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                Belum ada pengajuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
