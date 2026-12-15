@extends('layouts.app')

@section('title', ($mode ?? 'pengajuan') === 'riwayat' ? 'Riwayat Pengajuan | SIPERTA' : 'Verifikasi Pengajuan | SIPERTA')
@section('heading', ($mode ?? 'pengajuan') === 'riwayat' ? 'Riwayat Pengajuan & Verifikasi' : 'Pengajuan & Verifikasi Sertifikat')

@section('content')
    @if(($mode ?? 'pengajuan') === 'pengajuan' && $mahasiswaList->isNotEmpty() && $matkulList->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 p-6 mb-6 shadow-sm">
            <h2 class="font-bold text-[#163172] mb-4">Tambah Pengajuan Baru (Admin)</h2>
            <form method="POST" action="{{ route('admin.pengajuan.store') }}" class="grid md:grid-cols-5 gap-3 items-end">
                @csrf
                <label class="text-xs font-semibold text-slate-600">Mahasiswa
                    <select name="mahasiswa_id" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white">
                        <option value="">Pilih mahasiswa</option>
                        @foreach($mahasiswaList as $m)
                            <option value="{{ $m->id }}">{{ $m->nama }} ({{ $m->nim }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600">Mata Kuliah
                    <select name="mata_kuliah_id" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white">
                        <option value="">Pilih mata kuliah</option>
                        @foreach($matkulList as $mk)
                            <option value="{{ $mk->id }}">{{ $mk->nama }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-semibold text-slate-600">Jenis
                    <select name="jenis_pengajuan" class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm bg-white">
                        <option value="Individu">Individu</option>
                        <option value="Kelompok">Kelompok</option>
                    </select>
                </label>
                <div class="grid grid-cols-2 gap-2">
                    <label class="text-xs font-semibold text-slate-600">Semester
                        <input type="number" name="semester" min="1" max="14" value="5" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                    </label>
                    <label class="text-xs font-semibold text-slate-600">Tahun
                        <input name="tahun_akademik" value="2026/2027" required class="mt-1 w-full rounded-xl border border-slate-200 p-2.5 text-sm">
                    </label>
                </div>
                <button class="rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-2.5 px-4 text-sm transition">
                    ＋ Tambah
                </button>
            </form>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
            <h2 class="font-bold text-[#163172]">
                {{ ($mode ?? 'pengajuan') === 'riwayat' ? 'Riwayat Pengajuan Selesai / Dibatalkan' : 'Daftar Pengajuan Mahasiswa' }}
            </h2>

            <form method="GET" action="{{ ($mode ?? 'pengajuan') === 'riwayat' ? route('admin.riwayat') : route('admin.pengajuan') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, NIM, matkul..."
                       class="rounded-xl border border-slate-200 px-3 py-2 text-sm">
                @if(($mode ?? 'pengajuan') === 'pengajuan')
                    <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-sm bg-white">
                        <option value="">Semua Status</option>
                        @foreach(['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan'] as $st)
                            <option value="{{ $st }}" @selected(request('status') === $st)>{{ $st }}</option>
                        @endforeach
                    </select>
                @endif
                <button class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-sm font-semibold">Filter</button>
            </form>
        </div>

        <div class="space-y-5">
            @forelse($items as $x)
                <div class="rounded-xl border border-slate-100 p-5">
                    <div class="flex flex-wrap justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-[#1E56A0] bg-blue-50 px-2.5 py-1 rounded-lg">
                                    {{ $x->kode_pengajuan ?? ('#' . $x->id) }}
                                </span>
                                <span class="text-xs font-semibold text-slate-500">{{ $x->jenis_pengajuan ?? 'Individu' }}</span>
                            </div>
                            <h3 class="font-bold mt-2">{{ $x->nama_mahasiswa }} <span class="text-slate-400 font-normal">({{ $x->nim }})</span></h3>
                            <p class="text-sm text-slate-500">
                                {{ $x->nama_matkul }} · {{ $x->nama_dosen ?? 'Dosen belum ditentukan' }} · Pengajuan: {{ $x->tanggal_pengajuan }}
                                @if($x->tanggal_verifikasi)
                                    · Verifikasi: {{ $x->tanggal_verifikasi }}
                                @endif
                            </p>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="rounded-full bg-[#D6E4F0] px-3 py-1 text-xs font-bold text-[#163172]">{{ $x->status }}</span>
                            @if($x->status === 'Selesai')
                                <a href="{{ route('sertifikat.show', $x->id) }}"
                                   class="rounded-full bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 text-xs font-bold">
                                    Lihat Sertifikat
                                </a>
                            @endif
                            <form method="POST" action="{{ route('admin.pengajuan.delete', $x->id) }}" onsubmit="return confirm('Yakin ingin menghapus pengajuan ini beserta seluruh berkasnya?')">
                                @csrf
                                @method('DELETE')
                                <button class="rounded-full bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1 text-xs font-bold">Hapus</button>
                            </form>
                        </div>
                    </div>

                    @if($x->anggota->isNotEmpty())
                        <div class="mt-3 text-xs text-slate-600 bg-slate-50 rounded-lg p-3">
                            <span class="font-bold text-slate-700">Anggota Kelompok:</span>
                            {{ $x->anggota->map(fn($a) => $a->nama . ' (' . $a->nim . ')')->implode(', ') }}
                        </div>
                    @endif

                    <div class="mt-4">
                        @include('shared.progress-bar', ['status' => $x->status])
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3 text-sm">
                        @forelse($x->berkas as $b)
                            <a class="text-[#1E56A0] underline font-semibold" target="_blank" href="{{ route('berkas.lihat', $b->id) }}">
                                Lihat {{ $b->jenis }}
                            </a>
                        @empty
                            <span class="text-xs text-slate-400">Belum ada berkas persyaratan.</span>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('admin.pengajuan.update', $x->id) }}" class="mt-4 pt-4 border-t border-slate-100">
                        @csrf
                        @method('PATCH')

                        <div class="grid sm:grid-cols-3 gap-3 text-sm">
                            @foreach(['cek_jurnal' => 'Jurnal harian', 'cek_sk' => 'SK', 'cek_foto' => 'Sertifikat / Foto bukti'] as $key => $label)
                                <label class="flex gap-2 items-center">
                                    <input type="checkbox" name="{{ $key }}" value="1" @checked($x->$key) class="accent-[#1E56A0]">
                                    {{ $label }} sesuai
                                </label>
                            @endforeach
                        </div>

                        <div class="grid md:grid-cols-3 gap-3 mt-4">
                            <select name="status" class="rounded-lg border p-3 text-sm bg-white">
                                <option @selected($x->status === 'Belum diproses')>Belum diproses</option>
                                <option @selected($x->status === 'Proses')>Proses</option>
                                <option @selected($x->status === 'Selesai')>Selesai</option>
                                <option @selected($x->status === 'Dibatalkan')>Dibatalkan</option>
                            </select>
                            <input type="date" name="tanggal_verifikasi" value="{{ $x->tanggal_verifikasi ?? now()->toDateString() }}" class="rounded-lg border p-3 text-sm">
                            <input name="feedback" value="{{ $x->feedback }}" placeholder="Keterangan persetujuan / penolakan" class="rounded-lg border p-3 text-sm">
                        </div>

                        <button class="mt-3 rounded-lg bg-[#1E56A0] hover:bg-[#163172] px-5 py-2 text-white text-sm font-semibold">
                            Simpan Verifikasi
                        </button>
                    </form>

                    @if($x->verifikasi_list->isNotEmpty())
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Log Verifikasi Pengajuan</p>
                            <div class="space-y-2">
                                @foreach($x->verifikasi_list as $v)
                                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs">
                                        <form method="POST" action="{{ route('admin.verifikasi.update', $v->id) }}" class="flex flex-wrap items-center gap-2 flex-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="cek_jurnal" value="{{ $v->cek_jurnal ? 1 : 0 }}">
                                            <input type="hidden" name="cek_sk" value="{{ $v->cek_sk ? 1 : 0 }}">
                                            <input type="hidden" name="cek_foto" value="{{ $v->cek_foto ? 1 : 0 }}">
                                            <span class="font-bold text-[#163172]">{{ $v->nama_verifikator }} ({{ ucfirst($v->peran_verifikator) }})</span>
                                            <input type="date" name="tanggal_verifikasi" value="{{ $v->tanggal_verifikasi }}" class="rounded border px-2 py-1 bg-white">
                                            <select name="status" class="rounded border px-2 py-1 bg-white">
                                                @foreach(['Belum diproses', 'Proses', 'Selesai', 'Dibatalkan'] as $st)
                                                    <option value="{{ $st }}" @selected($v->status === $st)>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <input name="keterangan" value="{{ $v->keterangan }}" placeholder="Keterangan" class="rounded border px-2 py-1 bg-white flex-1 min-w-[140px]">
                                            <button class="text-blue-600 font-bold hover:underline">Ubah</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.verifikasi.delete', $v->id) }}" onsubmit="return confirm('Hapus catatan verifikasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-500 font-bold hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-center text-slate-400 py-10">Belum ada data pengajuan.</p>
            @endforelse
        </div>
    </div>
@endsection
