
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
            class="rounded-xl bg-[#1E56A0] text-white px-5 py-3 text-sm font-bold"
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

            <div class="bg-white rounded-2xl border p-6">

                <div class="flex flex-wrap justify-between gap-3">

                    <div>
                        <h2 class="font-bold text-[#163172]">
                            {{ $x->nama_matkul }}
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Dosen: {{ $x->nama_dosen ?? 'Belum ditentukan' }}
                            · Semester {{ $x->semester }}
                            · {{ $x->tahun_akademik }}
                        </p>
                    </div>

                    <span class="rounded-full bg-[#D6E4F0] text-[#163172] px-3 py-1 h-fit text-xs font-bold">
                        {{ $x->status }}
                    </span>

                </div>

                <!-- Progress Pengajuan -->
                <div class="mt-6 flex justify-between text-xs text-slate-500 mb-2">

                    <span>Progress pengajuan</span>

                    <b>{{ $progress }}%</b>

                </div>

                <div class="h-2.5 rounded-full bg-slate-100 overflow-hidden">

                    <div
                        class="h-full bg-[#1E56A0] rounded-full"
                        style="width: {{ $progress }}%"
                    ></div>

                </div>

                <!-- Berkas yang Diunggah -->
                <div class="mt-5 border-t pt-4">

                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        Berkas yang diunggah
                    </p>

                    <div class="flex flex-wrap gap-3 text-sm">

                        @forelse($x->berkas as $b)

                            <a
                                class="text-[#1E56A0] font-semibold underline"
                                target="_blank"
                                href="{{ asset('storage/'.$b->file_path) }}"
                            >
                                {{ $b->jenis }}
                            </a>

                        @empty

                            <span class="text-slate-400">
                                Belum ada berkas.
                            </span>

                        @endforelse

                    </div>

                </div>

                <!-- Feedback -->
                @if($x->feedback)

                    <p class="mt-4 rounded-lg bg-blue-50 text-[#163172] p-3 text-sm">
                        <b>Feedback:</b> {{ $x->feedback }}
                    </p>

                @endif

            </div>

        @empty

            <div class="bg-white rounded-2xl border p-12 text-center">

                <p class="font-bold text-[#163172]">
                    Belum ada pengajuan
                </p>

                <p class="text-sm text-slate-500 mt-2">
                    Mulai ajukan sertifikat asisten praktikum melalui tombol di atas.
                </p>

            </div>

        @endforelse

    </div>

@endsection
