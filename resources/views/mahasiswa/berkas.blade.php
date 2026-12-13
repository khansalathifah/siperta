@extends('layouts.app')

@section('title', 'Kelola Berkas Persyaratan | SIPERTA')
@section('heading', 'Kelola Berkas Persyaratan')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm flex flex-wrap justify-between items-center gap-3">
            <div>
                <span class="font-mono text-xs font-bold text-[#1E56A0] bg-blue-50 px-2.5 py-1 rounded-lg">
                    {{ $pengajuan->kode_pengajuan ?? ('#' . $pengajuan->id) }}
                </span>
                <h2 class="font-bold text-[#163172] text-lg mt-2">{{ $pengajuan->nama_matkul }}</h2>
                <p class="text-xs text-slate-400">Semester {{ $pengajuan->semester }} · {{ $pengajuan->tahun_akademik }}</p>
            </div>
            <a href="{{ route('mahasiswa.dashboard') }}" class="rounded-xl border border-slate-200 hover:bg-slate-50 px-4 py-2.5 text-sm font-bold text-slate-600">
                ← Kembali ke Dashboard
            </a>
        </div>

        <form method="POST" action="{{ route('mahasiswa.berkas.store', $pengajuan->id) }}" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            @csrf
            <h3 class="font-bold text-[#163172] mb-4">Tambah Berkas Persyaratan</h3>
            <div class="grid md:grid-cols-3 gap-4">
                <label class="text-sm font-semibold">Jenis Berkas
                    <select name="jenis" required class="mt-2 w-full rounded-xl border border-slate-200 p-3 bg-white">
                        <option value="Jurnal harian">Jurnal harian</option>
                        <option value="SK">SK</option>
                        <option value="Sertifikat fakultas">Sertifikat fakultas</option>
                        <option value="Foto bukti">Foto bukti</option>
                    </select>
                </label>
                <label class="text-sm font-semibold">File (PDF/JPG/PNG)
                    <input type="file" name="file" required accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-sm">
                </label>
                <label class="text-sm font-semibold">Catatan (opsional)
                    <input name="catatan" placeholder="Keterangan berkas" class="mt-2 w-full rounded-xl border border-slate-200 p-3 text-sm">
                </label>
            </div>
            <button class="mt-4 rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold px-5 py-2.5 text-sm">
                ＋ Unggah Berkas
            </button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <h3 class="font-bold text-[#163172] mb-4">Daftar Berkas Terunggah ({{ $berkas->count() }})</h3>
            <div class="space-y-3">
                @forelse($berkas as $b)
                    <div class="rounded-xl border border-slate-100 p-4 flex flex-wrap items-center justify-between gap-3">
                        <form method="POST" action="{{ route('mahasiswa.berkas.update', $b->id) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3 flex-1">
                            @csrf
                            @method('PUT')
                            <select name="jenis" class="rounded-lg border p-2 text-sm bg-white">
                                @foreach(['Jurnal harian', 'SK', 'Sertifikat fakultas', 'Foto bukti'] as $j)
                                    <option value="{{ $j }}" @selected($b->jenis === $j)>{{ $j }}</option>
                                @endforeach
                            </select>
                            <input name="catatan" value="{{ $b->catatan }}" placeholder="Catatan berkas" class="rounded-lg border p-2 text-sm flex-1 min-w-[160px]">
                            <input type="file" name="file" accept=".pdf,.jpg,.jpeg,.png" class="text-xs max-w-[200px]">
                            <a href="{{ route('berkas.lihat', $b->id) }}" target="_blank" class="text-[#1E56A0] text-xs font-bold underline">Lihat File</a>
                            <button class="rounded-lg bg-blue-50 hover:bg-blue-100 text-[#163172] px-3 py-1.5 text-xs font-bold">Simpan Ubah</button>
                        </form>
                        <form method="POST" action="{{ route('mahasiswa.berkas.delete', $b->id) }}" onsubmit="return confirm('Hapus berkas ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 text-xs font-bold">Hapus</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-400 text-center py-8">Belum ada berkas yang diunggah untuk pengajuan ini.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
