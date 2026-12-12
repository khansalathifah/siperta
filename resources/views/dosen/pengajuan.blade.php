@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan')
@section('heading', 'Verifikasi Pengajuan')

@section('content')
    <div class="space-y-5">
        @forelse ($items as $x)
            <form method="POST" action="{{ route('dosen.pengajuan.verifikasi', $x->id) }}" class="bg-white rounded-2xl border p-6">
                @csrf
                @method('PATCH')

                <div class="flex flex-wrap justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-[#163172]">{{ $x->nama_mahasiswa }} · {{ $x->nim }}</h2>
                        <p class="text-sm text-slate-500">{{ $x->nama_matkul }} · {{ $x->tanggal_pengajuan }}</p>
                    </div>
                    <span class="bg-[#D6E4F0] text-[#163172] rounded-full px-3 py-1 text-xs">
                        {{ $x->status }}
                    </span>
                </div>

                <div class="mt-4 flex flex-wrap gap-3 text-sm">
                    @foreach ($x->berkas as $b)
                        <a class="text-[#1E56A0] underline font-semibold" target="_blank" href="{{ asset('storage/' . $b->file_path) }}">
                            Lihat {{ $b->jenis }}
                        </a>
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-3 gap-3 mt-5 text-sm">
                    @foreach (['cek_jurnal' => 'Jurnal', 'cek_sk' => 'SK', 'cek_foto' => 'Foto bukti'] as $k => $v)
                        <label>
                            <input type="checkbox" name="{{ $k }}" value="1" @checked($x->$k) class="accent-[#1E56A0]">
                            {{ $v }} sesuai
                        </label>
                    @endforeach
                </div>

                <div class="grid sm:grid-cols-2 gap-3 mt-4">
                    <select name="status" class="border rounded-lg p-3">
                        <option value="Proses" @selected($x->status === 'Proses')>Proses</option>
                        <option value="Selesai" @selected($x->status === 'Selesai')>Selesai</option>
                        <option value="Dibatalkan" @selected($x->status === 'Dibatalkan')>Dibatalkan</option>
                    </select>
                    <input name="feedback" value="{{ $x->feedback }}" placeholder="Feedback untuk mahasiswa" class="border rounded-lg p-3">
                </div>

                <button class="mt-4 bg-[#1E56A0] text-white rounded-lg px-5 py-2 text-sm font-bold">
                    Simpan verifikasi
                </button>
            </form>
        @empty
            <div class="bg-white rounded-2xl border p-10 text-center text-slate-400">
                Belum ada pengajuan untuk mata kuliah yang kamu ampu.
            </div>
        @endforelse
    </div>
@endsection