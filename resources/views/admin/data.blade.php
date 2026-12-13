@extends('layouts.app')
@section('title', 'Kelola Data ' . ($jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis)))
@section('heading', 'Kelola Data ' . ($jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis)))
@section('content')
<div class="grid xl:grid-cols-[360px,1fr] gap-6 items-start">
    <form method="POST" action="{{ route('admin.data.store', $jenis) }}" class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
        @csrf
        <h2 class="font-extrabold text-[#163172] text-lg">Tambah {{ $jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis) }}</h2>
        <p class="text-xs text-slate-400 mt-1 mb-5">Lengkapi informasi berikut.</p>

        @foreach($cfg['fields'] as $field)
            @if($field === 'dosen_id')
                <label class="block text-sm font-semibold mb-4">Dosen Pengampu
                    <select name="dosen_id" class="mt-2 w-full rounded-xl border border-slate-200 p-3 bg-white">
                        <option value="">Pilih dosen</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}" @selected(old('dosen_id') == $d->id)>{{ $d->nama }}</option>
                        @endforeach
                    </select>
                </label>
            @elseif($field === 'aktif')
                <label class="block text-sm font-semibold mb-4">Status Mahasiswa
                    <select name="aktif" class="mt-2 w-full rounded-xl border border-slate-200 p-3 bg-white">
                        <option value="1" @selected(old('aktif', '1') == '1')>Aktif</option>
                        <option value="0" @selected(old('aktif') === '0')>Tidak Aktif</option>
                    </select>
                </label>
            @else
                <label class="block text-sm font-semibold mb-4">{{ in_array($field, ['sks', 'nim', 'nip']) ? strtoupper($field) : ucfirst(str_replace('_', ' ', $field)) }}
                    <input
                        type="{{ in_array($field, ['sks', 'semester']) ? 'number' : 'text' }}"
                        @if($field === 'sks') min="1" max="8" @elseif($field === 'semester') min="1" max="14" @endif
                        name="{{ $field }}"
                        value="{{ old($field, $field === 'semester' ? 1 : '') }}"
                        @if(in_array($field, ['nama', 'nim', 'nip', 'kode', 'semester'])) required @endif
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3 outline-none focus:ring-2 focus:ring-[#D6E4F0]"
                        placeholder="Masukkan {{ str_replace('_', ' ', $field) }}"
                    >
                </label>
            @endif
        @endforeach

        @if($jenis !== 'matakuliah')
            <div class="border-t border-slate-100 pt-5 mt-2">
                <h3 class="font-bold text-[#163172] mb-4">Informasi Akun</h3>
                <label class="block text-sm font-semibold mb-4">Email / Username
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3"
                        placeholder="nama@{{ $jenis === 'mahasiswa' ? 'student' : $jenis }}.univ.id"
                    >
                </label>
                <label class="block text-sm font-semibold mb-4">
                    Password
                    <input
                        type="password"
                        name="password"
                        minlength="4"
                        required
                        class="mt-2 w-full rounded-xl border border-slate-200 p-3"
                        placeholder="Minimal 4 karakter"
                    >
                </label>
            </div>
        @endif

        <button class="w-full rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-3 transition">Simpan Data</button>
    </form>

    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm min-w-0">
        <div class="flex flex-wrap justify-between gap-3 items-center mb-5">
            <div>
                <h2 class="font-extrabold text-[#163172] text-lg">
                    Daftar {{ $jenis === 'matakuliah' ? 'Mata Kuliah' : ucfirst($jenis) }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    {{ $items->count() }} data terdaftar
                </p>
            </div>

            <form method="GET" action="{{ route('admin.data', $jenis) }}" class="flex gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari data..."
                    class="rounded-xl border border-slate-200 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-[#D6E4F0]"
                >
                <button class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm whitespace-nowrap">
                <thead>
                    <tr class="text-left text-slate-400 border-b border-slate-100">
                        @foreach ($cfg['fields'] as $field)
                            <th class="py-3 px-3">{{ $field === 'dosen_id' ? 'Dosen Pengampu' : ucfirst(str_replace('_', ' ', $field)) }}</th>
                        @endforeach

                        @if ($jenis !== 'matakuliah')
                            <th class="py-3 px-3">Email</th>
                        @endif

                        <th class="py-3 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-b border-slate-50 hover:bg-slate-50">
                            @foreach ($cfg['fields'] as $field)
                                <td class="py-4 px-3">
                                    @if ($field === 'dosen_id')
                                        {{ $item->nama_dosen ?? (optional($dosen->firstWhere('id', $item->$field))->nama ?? '-') }}
                                    @elseif ($field === 'aktif')
                                        {{ $item->$field ? 'Aktif' : 'Tidak aktif' }}
                                    @else
                                        {{ $item->$field ?? '-' }}
                                    @endif
                                </td>
                            @endforeach

                            @if ($jenis !== 'matakuliah')
                                <td class="py-4 px-3">{{ $item->email ?? '-' }}</td>
                            @endif

                            <td class="py-4 px-3">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.data.edit', [$jenis, $item->id]) }}"
                                       class="text-blue-600 hover:text-blue-800 font-bold">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.data.delete', [$jenis, $item->id]) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="py-12 text-center text-slate-400">
                                Belum ada data {{ $jenis }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
