@extends('layouts.app')

@section('title', 'Monitoring Pengajuan')
@section('heading', 'Monitoring Pengajuan')

@section('content')
    <p class="text-slate-500 mb-6">
        Halaman publik untuk melihat informasi umum dan memantau status pengajuan sertifikat asisten praktikum melalui kode atau nama pengaju tanpa mengubah data.
    </p>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs text-slate-400 uppercase font-bold">Total Pengajuan</p>
            <p class="text-2xl font-extrabold text-[#163172] mt-1">{{ $stats['total'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs text-slate-400 uppercase font-bold">Sedang Diproses</p>
            <p class="text-2xl font-extrabold text-[#1E56A0] mt-1">{{ $stats['proses'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-5">
            <p class="text-xs text-slate-400 uppercase font-bold">Selesai</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $stats['selesai'] ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 mb-6">
        <form method="GET" action="{{ route('guest.dashboard') }}" class="flex flex-wrap gap-3">
            <input
                type="text"
                name="kode"
                value="{{ $search ?? '' }}"
                placeholder="Masukkan kode pengajuan (mis. SIP-2026-0001), NIM, nama, atau mata kuliah..."
                class="flex-1 min-w-[240px] rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:ring-2 focus:ring-[#D6E4F0]"
            >
            <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold px-6 py-3 text-sm">
                Lacak Pengajuan
            </button>
            @if(!empty($search))
                <a href="{{ route('guest.dashboard') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl border p-6 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-400 border-b">
                    <th class="py-3">Kode</th>
                    <th>Nama Pengaju</th>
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
                    <tr class="border-b last:border-0">
                        <td class="py-4 font-mono text-xs font-bold text-[#1E56A0]">
                            <a href="{{ route('guest.dashboard', ['kode' => $x->kode_pengajuan]) }}" class="hover:underline">
                                {{ $x->kode_pengajuan ?? ('#' . $x->id) }}
                            </a>
                        </td>
                        <td class="py-4 font-semibold">{{ $x->nama_mahasiswa }}</td>
                        <td>{{ $x->nama_matkul }}</td>
                        <td>{{ $x->nama_dosen ?? '-' }}</td>
                        <td>{{ $x->tanggal_pengajuan }}</td>
                        <td>{{ $x->status }}</td>
                        <td>
                            <div class="w-24 bg-slate-100 rounded-full h-2">
                                <div class="bg-[#1E56A0] h-2 rounded-full" style="width: {{ $p }}%"></div>
                            </div>
                            <span class="text-xs text-slate-400">{{ $p }}%</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-slate-400">
                            Belum ada data pengajuan yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
