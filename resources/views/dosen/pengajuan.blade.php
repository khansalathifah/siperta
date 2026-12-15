@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan')
@section('heading', 'Verifikasi Pengajuan')

@section('content')
    <div class="space-y-5">
        @forelse ($items as $x)
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="font-mono text-xs font-bold text-[#1E56A0] bg-blue-50 px-2.5 py-1 rounded-lg">
                                {{ $x->kode_pengajuan ?? ('#' . $x->id) }}
                            </span>
                            <span class="text-xs font-semibold text-slate-500">{{ $x->jenis_pengajuan ?? 'Individu' }}</span>
                        </div>
                        <h2 class="font-bold text-[#163172]">{{ $x->nama_mahasiswa }} · {{ $x->nim }}</h2>
                        <p class="text-sm text-slate-500">
                            {{ $x->nama_matkul }} · Pengajuan: {{ $x->tanggal_pengajuan }}
                            @if($x->tanggal_verifikasi)
                                · Verifikasi: {{ $x->tanggal_verifikasi }}
                            @endif
                        </p>
                    </div>
                    <div class="flex items-start gap-2">
                        <span class="bg-[#D6E4F0] text-[#163172] rounded-full px-3 py-1 h-fit text-xs font-bold">
                            {{ $x->status }}
                        </span>
                        @if($x->status === 'Selesai')
                            <a href="{{ route('sertifikat.show', $x->id) }}"
                               class="rounded-full bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1 text-xs font-bold">
                                Lihat Sertifikat
                            </a>
                        @endif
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
                    @forelse ($x->berkas as $b)
                        <a class="text-[#1E56A0] underline font-semibold" target="_blank" href="{{ route('berkas.lihat', $b->id) }}">
                            Lihat {{ $b->jenis }}
                        </a>
                    @empty
                        <span class="text-xs text-slate-400">Belum ada berkas.</span>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('dosen.pengajuan.verifikasi', $x->id) }}" class="mt-5 pt-4 border-t border-slate-100">
                    @csrf
                    @method('PATCH')

                    <div class="grid sm:grid-cols-3 gap-3 text-sm">
                        @foreach (['cek_jurnal' => 'Jurnal', 'cek_sk' => 'SK', 'cek_foto' => 'Sertifikat / Foto bukti'] as $k => $v)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="{{ $k }}" value="1" @checked($x->$k) class="accent-[#1E56A0]">
                                {{ $v }} sesuai
                            </label>
                        @endforeach
                    </div>

                    <div class="grid sm:grid-cols-3 gap-3 mt-4">
                        <select name="status" class="border rounded-lg p-3 text-sm bg-white">
                            <option value="Proses" @selected($x->status === 'Proses')>Proses</option>
                            <option value="Selesai" @selected($x->status === 'Selesai')>Selesai</option>
                            <option value="Dibatalkan" @selected($x->status === 'Dibatalkan')>Dibatalkan</option>
                        </select>
                        <input type="date" name="tanggal_verifikasi" value="{{ $x->tanggal_verifikasi ?? now()->toDateString() }}" class="border rounded-lg p-3 text-sm">
                        <input name="feedback" value="{{ $x->feedback }}" placeholder="Feedback untuk mahasiswa" class="border rounded-lg p-3 text-sm">
                    </div>

                    <button class="mt-4 bg-[#1E56A0] hover:bg-[#163172] text-white rounded-lg px-5 py-2 text-sm font-bold">
                        Simpan verifikasi
                    </button>
                </form>

                @if($x->verifikasi_list->isNotEmpty())
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Riwayat Verifikasi</p>
                        <div class="space-y-2">
                            @foreach($x->verifikasi_list as $v)
                                <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg bg-slate-50 px-3 py-2 text-xs">
                                    @if((int) $v->user_id === (int) auth()->id())
                                        <form method="POST" action="{{ route('dosen.verifikasi.update', $v->id) }}" class="flex flex-wrap items-center gap-2 flex-1">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="cek_jurnal" value="{{ $v->cek_jurnal ? 1 : 0 }}">
                                            <input type="hidden" name="cek_sk" value="{{ $v->cek_sk ? 1 : 0 }}">
                                            <input type="hidden" name="cek_foto" value="{{ $v->cek_foto ? 1 : 0 }}">
                                            <span class="font-bold text-[#163172]">{{ $v->nama_verifikator }}</span>
                                            <input type="date" name="tanggal_verifikasi" value="{{ $v->tanggal_verifikasi }}" class="rounded border px-2 py-1 bg-white">
                                            <select name="status" class="rounded border px-2 py-1 bg-white">
                                                @foreach(['Proses', 'Selesai', 'Dibatalkan'] as $st)
                                                    <option value="{{ $st }}" @selected($v->status === $st)>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <input name="keterangan" value="{{ $v->keterangan }}" placeholder="Keterangan" class="rounded border px-2 py-1 bg-white flex-1 min-w-[140px]">
                                            <button class="text-blue-600 font-bold hover:underline">Ubah</button>
                                        </form>
                                        <form method="POST" action="{{ route('dosen.verifikasi.delete', $v->id) }}" onsubmit="return confirm('Hapus catatan verifikasi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-500 font-bold hover:underline">Hapus</button>
                                        </form>
                                    @else
                                        <span><b>{{ $v->nama_verifikator }} ({{ ucfirst($v->peran_verifikator) }})</b> · {{ $v->tanggal_verifikasi }} · {{ $v->status }} — {{ $v->keterangan ?? '-' }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border p-10 text-center text-slate-400">
                Belum ada pengajuan untuk mata kuliah yang kamu ampu.
            </div>
        @endforelse
    </div>
@endsection
