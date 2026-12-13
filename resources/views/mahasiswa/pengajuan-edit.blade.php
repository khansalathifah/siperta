@extends('layouts.app')

@section('title', 'Edit Pengajuan | SIPERTA')
@section('heading', 'Ubah Data Pengajuan')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-6 md:p-8 shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
                <div>
                    <span class="font-mono text-xs font-bold text-[#1E56A0] bg-blue-50 px-2.5 py-1 rounded-lg">
                        {{ $pengajuan->kode_pengajuan ?? ('#' . $pengajuan->id) }}
                    </span>
                    <h2 class="font-extrabold text-[#163172] text-xl mt-2">Ubah Detail Pengajuan</h2>
                </div>
                <a href="{{ route('mahasiswa.berkas', $pengajuan->id) }}" class="text-sm font-bold text-[#1E56A0] hover:underline">
                    Kelola Berkas Persyaratan →
                </a>
            </div>

            <form method="POST" action="{{ route('mahasiswa.pengajuan.update', $pengajuan->id) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid sm:grid-cols-2 gap-4">
                    <label class="text-sm font-semibold">Mata Kuliah
                        <select name="mata_kuliah_id" required class="mt-2 w-full border rounded-xl p-3 bg-white">
                            @foreach ($matkul as $m)
                                <option value="{{ $m->id }}" @selected(old('mata_kuliah_id', $pengajuan->mata_kuliah_id) == $m->id)>{{ $m->nama }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="text-sm font-semibold">Jenis Pengajuan
                        <select name="jenis_pengajuan" class="mt-2 w-full border rounded-xl p-3 bg-white">
                            <option value="Individu" @selected(old('jenis_pengajuan', $pengajuan->jenis_pengajuan) === 'Individu')>Individu</option>
                            <option value="Kelompok" @selected(old('jenis_pengajuan', $pengajuan->jenis_pengajuan) === 'Kelompok')>Kelompok</option>
                        </select>
                    </label>

                    <label class="text-sm font-semibold">Semester
                        <input type="number" min="1" max="14" name="semester" value="{{ old('semester', $pengajuan->semester) }}" required class="mt-2 w-full border rounded-xl p-3">
                    </label>

                    <label class="text-sm font-semibold">Tahun Akademik
                        <input name="tahun_akademik" value="{{ old('tahun_akademik', $pengajuan->tahun_akademik) }}" required class="mt-2 w-full border rounded-xl p-3">
                    </label>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold px-6 py-3 text-sm">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('mahasiswa.dashboard') }}" class="rounded-xl border border-slate-200 hover:bg-slate-50 px-6 py-3 text-sm font-bold text-slate-600">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 md:p-8 shadow-sm">
            <h3 class="font-bold text-[#163172] text-lg mb-4">Kelola Anggota Kelompok</h3>

            <form method="POST" action="{{ route('mahasiswa.anggota.store', $pengajuan->id) }}" class="grid sm:grid-cols-3 gap-3 mb-5">
                @csrf
                <input name="nim" required placeholder="NIM anggota" class="rounded-xl border border-slate-200 p-3 text-sm">
                <input name="nama" required placeholder="Nama anggota" class="rounded-xl border border-slate-200 p-3 text-sm">
                <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold p-3 text-sm">
                    ＋ Tambah Anggota
                </button>
            </form>

            <div class="space-y-2">
                @forelse($anggota as $a)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 p-3">
                        <form method="POST" action="{{ route('mahasiswa.anggota.update', $a->id) }}" class="flex flex-wrap items-center gap-2 flex-1">
                            @csrf
                            @method('PUT')
                            <input name="nim" value="{{ $a->nim }}" required class="rounded-lg border bg-white px-3 py-1.5 text-sm w-36">
                            <input name="nama" value="{{ $a->nama }}" required class="rounded-lg border bg-white px-3 py-1.5 text-sm flex-1 min-w-[160px]">
                            <button class="text-blue-600 font-bold text-xs hover:underline">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('mahasiswa.anggota.delete', $a->id) }}" onsubmit="return confirm('Hapus anggota ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 font-bold text-xs hover:underline">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum ada anggota kelompok.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
