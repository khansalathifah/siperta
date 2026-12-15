@extends('layouts.app')

@section('title', 'Sertifikat Asisten Praktikum | SIPERTA')
@section('heading', 'Sertifikat Asisten Praktikum')

@section('content')
    @php
        $kode = $pengajuan->kode_pengajuan ?? ('SIP-' . $pengajuan->id);
        $tglVerifikasi = $pengajuan->tanggal_verifikasi
            ? \Carbon\Carbon::parse($pengajuan->tanggal_verifikasi)->translatedFormat('d F Y')
            : \Carbon\Carbon::parse($pengajuan->updated_at ?? now())->translatedFormat('d F Y');
    @endphp

    <div class="mb-6 flex flex-wrap items-center justify-between gap-3 print:hidden">
        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('akun.profil') }}"
           class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-600">
            ← Kembali
        </a>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('guest.dashboard', ['kode' => $kode]) }}" target="_blank"
               class="rounded-xl border border-[#1E56A0]/30 bg-blue-50 hover:bg-blue-100 px-4 py-2.5 text-sm font-bold text-[#163172]">
                Verifikasi Publik ↗
            </a>
            <button type="button" onclick="window.print()"
                    class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white px-5 py-2.5 text-sm font-bold shadow-sm">
                🖨 Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-3xl border-4 border-[#163172] p-3 shadow-lg print:shadow-none print:max-w-none print:rounded-none">
        <div class="border-2 border-[#D6E4F0] rounded-2xl p-8 sm:p-12 relative overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-200 pb-6">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('images/logo-siperta.png') }}" alt="Logo SIPERTA" class="h-14 w-auto object-contain">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-[#1E56A0]">Sistem Informasi Pengajuan Sertifikat</p>
                        <h2 class="text-xl font-extrabold text-[#163172]">SIPERTA · Program Studi</h2>
                    </div>
                </div>
                <div class="text-right">
                    <span class="inline-block rounded-full bg-emerald-100 text-emerald-800 px-3 py-1 text-xs font-bold">
                        ✓ TERVERIFIKASI
                    </span>
                    <p class="font-mono text-xs font-bold text-slate-500 mt-1.5">No. {{ $kode }}</p>
                </div>
            </div>

            <div class="text-center my-10">
                <p class="text-xs font-bold uppercase tracking-[0.25em] text-[#1E56A0]">Sertifikat Penghargaan</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-[#163172] mt-2 tracking-tight">
                    ASISTEN PRAKTIKUM
                </h1>
                <p class="text-sm text-slate-500 mt-5">Diberikan kepada:</p>

                <p class="text-2xl sm:text-3xl font-extrabold text-[#163172] mt-2">
                    {{ $pengajuan->nama_mahasiswa }}
                </p>
                <p class="text-sm font-semibold text-slate-600 mt-1">
                    NIM {{ $pengajuan->nim }}
                    @if($pengajuan->prodi) · {{ $pengajuan->prodi }} @endif
                    @if($pengajuan->kelas) · Kelas {{ $pengajuan->kelas }} @endif
                </p>

                @if($anggota->isNotEmpty())
                    <div class="mt-4 inline-block rounded-xl bg-slate-50 border border-slate-200 px-5 py-3 text-left">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Anggota Kelompok Asisten</p>
                        <ul class="text-xs font-semibold text-slate-700 space-y-0.5">
                            @foreach($anggota as $a)
                                <li>• {{ $a->nama }} ({{ $a->nim }})</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto mt-6 leading-relaxed">
                    Telah melaksanakan tugas dan kontribusi dengan baik sebagai
                    <span class="font-bold text-[#163172]">Asisten Praktikum</span>
                    pada mata kuliah:
                </p>

                <div class="mt-4 inline-block rounded-2xl bg-[#D6E4F0]/40 border border-[#D6E4F0] px-6 py-4">
                    <p class="text-lg sm:text-xl font-extrabold text-[#163172]">
                        {{ $pengajuan->kode_matkul }} — {{ $pengajuan->nama_matkul }}
                    </p>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">
                        Semester {{ $pengajuan->semester }} · Tahun Akademik {{ $pengajuan->tahun_akademik }}
                        @if($pengajuan->sks) · {{ $pengajuan->sks }} SKS @endif
                    </p>
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-8 pt-8 border-t border-slate-200 items-end text-sm">
                <div>
                    <p class="text-xs text-slate-400">Tanggal Pengajuan: {{ $pengajuan->tanggal_pengajuan }}</p>
                    <p class="text-xs text-slate-400 mt-1">Tanggal Verifikasi: {{ $tglVerifikasi }}</p>
                    <p class="text-xs text-slate-400 mt-1">Jenis Pengajuan: {{ $pengajuan->jenis_pengajuan ?? 'Individu' }}</p>
                </div>

                <div class="sm:text-right">
                    <p class="text-xs text-slate-500">Disetujui dan diverifikasi pada {{ $tglVerifikasi }}</p>
                    <p class="text-xs text-slate-500">Dosen Pengampu Mata Kuliah</p>
                    <div class="mt-12 inline-block text-left sm:text-right">
                        <p class="font-extrabold text-[#163172] underline decoration-[#D6E4F0] underline-offset-4">
                            {{ $pengajuan->nama_dosen ?? 'Dosen Pengampu' }}
                        </p>
                        @if($pengajuan->nip_dosen)
                            <p class="text-xs text-slate-500 mt-1">NIP. {{ $pengajuan->nip_dosen }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
