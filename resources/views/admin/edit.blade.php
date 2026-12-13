@extends('layouts.app')

@section('title', 'Edit Data ' . ($jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis)))
@section('heading', 'Edit Data ' . ($jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis)))

@section('content')
<div class="max-w-3xl mx-auto bg-white border border-slate-100 rounded-2xl p-6 md:p-8 shadow-sm">
    <div class="mb-6">
        <h2 class="font-extrabold text-[#163172] text-xl">
            Edit {{ $jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis) }}
        </h2>
        <p class="text-sm text-slate-400 mt-1">
            Ubah informasi data berikut sesuai kebutuhan.
        </p>
    </div>

    <form method="POST" action="{{ route('admin.data.update', [$jenis, $item->id]) }}">
        @csrf
        @method('PUT')

        @foreach($cfg['fields'] as $field)
            @if($field === 'dosen_id')
                <label class="block text-sm font-semibold mb-4">
                    Dosen Pengampu
                    <select name="dosen_id" class="mt-2 w-full rounded-xl border border-slate-200 p-3 bg-white">
                        <option value="">Pilih dosen</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}" {{ old('dosen_id', $item->dosen_id) == $d->id ? 'selected' : '' }}>
                                {{ $d->nama }}
                            </option>
                        @endforeach
                    </select>
                </label>
            @elseif($field === 'aktif')
                <label class="block text-sm font-semibold mb-4">
                    Status Mahasiswa
                    <select name="aktif" class="mt-2 w-full rounded-xl border border-slate-200 p-3 bg-white">
                        <option value="1" {{ old('aktif', $item->aktif) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !old('aktif', $item->aktif) ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </label>
            @else
                <label class="block text-sm font-semibold mb-4">
                    {{ in_array($field, ['sks', 'nim', 'nip']) ? strtoupper($field) : ucfirst(str_replace('_', ' ', $field)) }}
                    <input
                        type="{{ in_array($field, ['sks', 'semester']) ? 'number' : 'text' }}"
                        @if($field === 'sks') min="1" max="8" @elseif($field === 'semester') min="1" max="14" @endif
                        name="{{ $field }}"
                        value="{{ old($field, $item->$field) }}"
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3 outline-none focus:ring-2 focus:ring-[#D6E4F0]"
                        @if(in_array($field, ['nama', 'nim', 'nip', 'kode', 'semester'])) required @endif
                        placeholder="Masukkan {{ str_replace('_', ' ', $field) }}"
                    >
                </label>
            @endif
        @endforeach

        @if($jenis !== 'matakuliah')
            <div class="border-t border-slate-100 pt-5 mt-4">
                <h3 class="font-bold text-[#163172] mb-4">Informasi Akun</h3>

                <label class="block text-sm font-semibold mb-4">
                    Email / Username
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email ?? '') }}"
                        required
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3"
                        placeholder="Masukkan email"
                    >
                </label>

                <label class="block text-sm font-semibold mb-4">
                    Password Baru
                    <input
                        type="password"
                        name="password"
                        minlength="4"
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3"
                        placeholder="Kosongkan jika tidak ingin mengganti password"
                    >
                    <p class="text-xs text-slate-400 mt-2">
                        Password lama tetap digunakan jika kolom ini dikosongkan.
                    </p>
                </label>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row gap-3 mt-8">
            <button type="submit"
                class="flex-1 rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-3 transition">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.data', $jenis) }}"
                class="flex-1 text-center rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold py-3 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
