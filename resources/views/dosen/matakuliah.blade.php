@extends('layouts.app')

@section('title', 'Mata Kuliah & Konfirmasi Asisten | SIPERTA')
@section('heading', 'Mata Kuliah & Konfirmasi Asisten Praktikum')

@section('content')
    <div class="space-y-6">
        @forelse ($items as $x)
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-[#1E56A0]">{{ $x->kode }}</p>
                        <h2 class="font-extrabold text-[#163172] text-lg mt-1">{{ $x->nama }}</h2>
                    </div>
                    <div class="flex gap-2">
                        <span class="rounded-full bg-[#D6E4F0] text-[#163172] px-3 py-1 text-xs font-bold">
                            {{ $x->konfirmasi->count() }} konfirmasi
                        </span>
                        <span class="rounded-full bg-slate-100 text-slate-700 px-3 py-1 text-xs font-bold">
                            {{ $x->asisten->count() }} sertifikat selesai
                        </span>
                    </div>
                </div>

                @if($mahasiswaList->isNotEmpty())
                    <form method="POST" action="{{ route('dosen.asisten.store') }}" class="mt-5 pt-4 border-t grid md:grid-cols-6 gap-3 items-end">
                        @csrf
                        <input type="hidden" name="mata_kuliah_id" value="{{ $x->id }}">
                        <label class="text-xs font-semibold text-slate-600 md:col-span-2">Mahasiswa Asisten
                            <select name="mahasiswa_id" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white">
                                <option value="">Pilih mahasiswa</option>
                                @foreach($mahasiswaList as $m)
                                    <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->nim }})</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="text-xs font-semibold text-slate-600">Semester
                            <input type="number" name="semester" min="1" max="14" value="5" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-slate-600">Tahun
                            <input name="tahun_akademik" value="2026/2027" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                        </label>
                        <label class="text-xs font-semibold text-slate-600">Status
                            <select name="status_konfirmasi" class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white">
                                <option value="Terkonfirmasi">Terkonfirmasi</option>
                                <option value="Menunggu">Menunggu</option>
                                <option value="Ditolak">Ditolak</option>
                            </select>
                        </label>
                        <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-2.5 px-4 text-sm">
                            ＋ Konfirmasi
                        </button>
                        <label class="text-xs font-semibold text-slate-600 md:col-span-6">Catatan Keterlibatan (opsional)
                            <input name="catatan" placeholder="Contoh: Asisten praktikum kelas A & B" class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                        </label>
                    </form>
                @endif

                <div class="border-t mt-5 pt-4">
                    <p class="text-xs uppercase tracking-wider text-slate-400 font-bold mb-3">
                        Daftar Konfirmasi Keterlibatan Asisten
                    </p>
                    <div class="space-y-2">
                        @forelse($x->konfirmasi as $k)
                            <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 p-3 text-sm">
                                <form method="POST" action="{{ route('dosen.asisten.update', $k->id) }}" class="flex flex-wrap items-center gap-2 flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <div class="min-w-[180px]">
                                        <p class="font-semibold text-[#163172]">{{ $k->nama_mahasiswa }}</p>
                                        <p class="text-xs text-slate-400">{{ $k->nim }} · Sem {{ $k->semester }} ({{ $k->tahun_akademik }})</p>
                                    </div>
                                    <select name="status_konfirmasi" class="rounded-lg border px-2.5 py-1.5 text-xs bg-white">
                                        @foreach(['Terkonfirmasi', 'Menunggu', 'Ditolak'] as $st)
                                            <option value="{{ $st }}" @selected($k->status_konfirmasi === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <input name="catatan" value="{{ $k->catatan }}" placeholder="Catatan" class="rounded-lg border px-2.5 py-1.5 text-xs bg-white flex-1 min-w-[150px]">
                                    <button class="text-blue-600 font-bold text-xs hover:underline">Simpan</button>
                                </form>
                                <form method="POST" action="{{ route('dosen.asisten.delete', $k->id) }}" onsubmit="return confirm('Hapus konfirmasi asisten ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 font-bold text-xs hover:underline">Hapus</button>
                                </form>
                            </div>
                        @empty
                            <p class="text-sm text-slate-400">Belum ada konfirmasi asisten yang ditambahkan.</p>
                        @endforelse
                    </div>
                </div>

                @if($x->asisten->isNotEmpty())
                    <div class="border-t mt-5 pt-4">
                        <p class="text-xs uppercase tracking-wider text-slate-400 font-bold mb-3">
                            Asisten dengan Pengajuan Sertifikat Selesai
                        </p>
                        <div class="grid sm:grid-cols-2 gap-2">
                            @foreach ($x->asisten as $a)
                                <div class="flex items-center gap-3 py-2">
                                    <div class="w-9 h-9 rounded-full bg-[#D6E4F0] text-[#163172] grid place-items-center font-bold">
                                        {{ strtoupper(substr($a->nama, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold">{{ $a->nama }}</p>
                                        <p class="text-xs text-slate-400">{{ $a->nim }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border p-12 text-center text-slate-400">
                Belum ada mata kuliah yang ditautkan ke akun dosen ini. Silakan minta Admin menautkan dosen pengampu pada menu Data Mata Kuliah.
            </div>
        @endforelse
    </div>
@endsection
