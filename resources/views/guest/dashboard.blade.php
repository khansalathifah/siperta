@extends('layouts.app')

@section('title', 'Monitoring Pengajuan')
@section('heading', 'Monitoring Pengajuan')

@section('content')
    <p class="text-slate-500 mb-6">
        Halaman publik untuk melihat perkembangan pengajuan sertifikat asisten praktikum.
    </p>

    <div class="bg-white rounded-2xl border p-6 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-400 border-b">
                    <th class="py-3">Nama Pengaju</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $x)
                    @php
                        $p = $x->status === 'Selesai'
                            ? 100
                            : ($x->status === 'Proses'
                                ? 55
                                : ($x->status === 'Dibatalkan' ? 0 : 15));
                    @endphp
                    <tr class="border-b">
                        <td class="py-4 font-semibold">{{ $x->nama_mahasiswa }}</td>
                        <td>{{ $x->nama_matkul }}</td>
                        <td>{{ $x->nama_dosen ?? '-' }}</td>
                        <td>{{ $x->tanggal_pengajuan }}</td>
                        <td>{{ $x->status }}</td>
                        <td>
                            <div class="w-24 bg-slate-100 rounded-full h-2">
                                <div class="bg-[#1E56A0] h-2 rounded-full" style="width:p"></div>
                            </div>
                            <span class="text-xs text-slate-400">{{ $p }}%</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">
                            Belum ada data pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection