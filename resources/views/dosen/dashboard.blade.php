@extends('layouts.app')

@section('title', 'Dashboard Dosen | SIPERTA')
@section('heading', 'Dashboard Dosen')

@section('content')
    <p class="text-slate-500 mb-7">
        Selamat datang, {{ auth()->user()->name }}. Pantau mata kuliah, konfirmasi asisten, dan pengajuan asisten praktikum yang perlu ditinjau.
    </p>

    <div class="grid sm:grid-cols-3 gap-5 mb-8">
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <p class="text-sm text-slate-500">Mata Kuliah Diampu</p>
            <p class="text-4xl font-extrabold text-[#163172] mt-3">{{ $matkul }}</p>
            <a href="{{ route('dosen.matakuliah') }}" class="text-sm text-[#1E56A0] font-bold mt-4 inline-block">
                Lihat mata kuliah →
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <p class="text-sm text-slate-500">Asisten Terkonfirmasi</p>
            <p class="text-4xl font-extrabold text-[#163172] mt-3">{{ $asistenCount ?? 0 }}</p>
            <a href="{{ route('dosen.matakuliah') }}" class="text-sm text-[#1E56A0] font-bold mt-4 inline-block">
                Kelola konfirmasi →
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <p class="text-sm text-slate-500">Pengajuan Perlu Ditinjau</p>
            <p class="text-4xl font-extrabold text-[#163172] mt-3">{{ $pending }}</p>
            <a href="{{ route('dosen.pengajuan') }}" class="text-sm text-[#1E56A0] font-bold mt-4 inline-block">
                Verifikasi sekarang →
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6">
        <h2 class="font-bold text-[#163172] mb-4">Pengajuan Terbaru</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-slate-400 border-b">
                    <tr>
                        <th class="py-3">Kode</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Progress</th>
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
