@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('heading', 'Dashboard Mahasiswa')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
        <p class="text-slate-500">
            Pantau perkembangan pengajuan sertifikat asisten praktikum kamu.
        </p>

        <a
            href="{{ route('mahasiswa.pengajuan') }}"
            class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white px-5 py-3 text-sm font-bold transition"
        >
            ＋ Buat Pengajuan
        </a>
    </div>

    <div class="space-y-5">
        @forelse($items as $x)
            @php
                $progress = $x->status === 'Selesai'
                    ? 100
                    : ($x->status === 'Proses'
                        ? 55
                        : ($x->status === 'Dibatalkan' ? 0 : 15));
            @endphp

            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-bold text-[#1E56A0] bg-blue-50 px-2.5 py-1 rounded-lg">
                                {{ $x->kode_pengajuan ?? ('#' . $x->id) }}
                            </span>
                            <span class="text-xs font-semibold text-slate-500">{{ $x->jenis_pengajuan ?? 'Individu' }}</span>
                            @if($x->kode_pengajuan)
                                <a href="{{ route('guest.dashboard', ['kode' => $x->kode_pengajuan]) }}" target="_blank" class="text-xs text-[#1E56A0] hover:underline">
                                    Tautan pantau ↗
                                </a>
                            @endif
                        </div>

                        <h2 class="font-bold text-[#163172]">
                            {{ $x->nama_matkul }}
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Dosen: {{ $x->nama_dosen ?? 'Belum ditentukan' }}
                            · Semester {{ $x->semester }}
                            · {{ $x->tahun_akademik }}
                            · Diajukan {{ $x->tanggal_pengajuan }}
                        </p>
                    </div>

                    <div class="flex flex-wrap items-start gap-2">
                        <span class="rounded-full bg-[#D6E4F0] text-[#163172] px-3 py-1 h-fit text-xs font-bold">
                            {{ $x->status }}
                        </span>
                    </div>
                </div>

                @if($x->anggota->isNotEmpty())
                    <div class="mt-4 rounded-xl bg-slate-50 p-3 text-xs text-slate-600">
                        <span class="font-bold text-slate-700">Anggota Kelompok:</span>
                        {{ $x->anggota->map(fn($a) => $a->nama . ' (' . $a->nim . ')')->implode(', ') }}
                    </div>
                @endif

                <div class="mt-6 flex justify-between text-xs text-slate-500 mb-2">
                    <span>Progress pengajuan</span>
                    <b>{{ $progress }}%</b>
                </div>

                <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden">
                    <div
                        class="h-full bg-[#1E56A0] rounded-full transition-all"
                        style="width: {{ $progress }}%"
                    ></div>
                </div>

                <div class="mt-5 border-t pt-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Berkas yang diunggah
                        </p>
                        <a href="{{ route('mahasiswa.berkas', $x->id) }}" class="text-xs font-bold text-[#1E56A0] hover:underline">
                            Kelola Berkas →
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-3 text-sm">
                        @forelse($x->berkas as $b)
                            <a
                                class="text-[#1E56A0] font-semibold underline"
                                target="_blank"
                                href="{{ route('berkas.lihat', $b->id) }}"
                            >
                                {{ $b->jenis }}
                            </a>
                        @empty
                            <span class="text-slate-400">Belum ada berkas.</span>
                        @endforelse
                    </div>
                </div>

                @if($x->feedback)
                    <p class="mt-4 rounded-lg bg-blue-50 text-[#163172] p-3 text-sm">
                        <b>Feedback:</b> {{ $x->feedback }}
                        @if($x->tanggal_verifikasi)
                            <span class="text-xs text-slate-500">({{ $x->tanggal_verifikasi }})</span>
                        @endif
                    </p>
                @endif

                <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-3">
                    <a href="{{ route('mahasiswa.berkas', $x->id) }}"
                       class="rounded-xl border border-slate-200 hover:bg-slate-50 px-4 py-2 text-xs font-bold text-[#163172]">
                        Kelola Berkas
                    </a>

                    @if(in_array($x->status, ['Belum diproses', 'Dibatalkan'], true))
                        <a href="{{ route('mahasiswa.pengajuan.edit', $x->id) }}"
                           class="rounded-xl bg-[#D6E4F0] hover:bg-blue-200 px-4 py-2 text-xs font-bold text-[#163172]">
                            Ubah Pengajuan
                        </a>

                        <form method="POST" action="{{ route('mahasiswa.pengajuan.delete', $x->id) }}"
                              onsubmit="return confirm('Yakin ingin menghapus pengajuan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-xl bg-red-50 hover:bg-red-100 px-4 py-2 text-xs font-bold text-red-600">
                                Hapus Pengajuan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border p-12 text-center">
                <p class="font-bold text-[#163172]">Belum ada pengajuan</p>
                <p class="text-sm text-slate-500 mt-2">
                    Mulai ajukan sertifikat asisten praktikum melalui tombol di atas.
                </p>
            </div>
        @endforelse
    </div>
@endsection
