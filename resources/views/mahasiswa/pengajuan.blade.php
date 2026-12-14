@extends('layouts.app')

@section('title', 'Buat Pengajuan')
@section('heading', 'Form Pengajuan Sertifikat')

@section('content')
    <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data" class="max-w-3xl bg-white rounded-2xl border p-6 md:p-8">
        @csrf

        <div class="grid sm:grid-cols-2 gap-5">
            <label class="text-sm font-semibold">
                Mata Kuliah
                <select name="mata_kuliah_id" required class="mt-2 w-full border rounded-xl p-3 bg-white">
                    <option value="">Pilih mata kuliah</option>
                    @foreach ($matkul as $m)
                        <option value="{{ $m->id }}" @selected(old('mata_kuliah_id') == $m->id)>{{ $m->nama }}</option>
                    @endforeach
                </select>
            </label>

            <label class="text-sm font-semibold">
                Jenis Pengajuan
                <select name="jenis_pengajuan" id="jenis_pengajuan" class="mt-2 w-full border rounded-xl p-3 bg-white">
                    <option value="Individu" @selected(old('jenis_pengajuan', 'Individu') === 'Individu')>Individu</option>
                    <option value="Kelompok" @selected(old('jenis_pengajuan') === 'Kelompok')>Kelompok</option>
                </select>
            </label>

            <label class="text-sm font-semibold">
                Semester
                <input type="number" min="1" max="14" name="semester" value="{{ old('semester') }}" required class="mt-2 w-full border rounded-xl p-3" placeholder="Contoh: 5">
            </label>

            <label class="text-sm font-semibold">
                Tahun Akademik
                <input name="tahun_akademik" value="{{ old('tahun_akademik', '2026/2027') }}" required placeholder="2026/2027" class="mt-2 w-full border rounded-xl p-3">
            </label>
        </div>

        <div id="anggota-section" class="mt-6 rounded-xl border border-slate-100 bg-slate-50 p-4 hidden">
            <div class="flex justify-between items-center mb-3">
                <div>
                    <h3 class="font-bold text-sm text-[#163172]">Anggota Kelompok</h3>
                    <p class="text-xs text-slate-400">Tambahkan rekan asisten jika pengajuan dilakukan berkelompok.</p>
                </div>
                <button type="button" id="tambah-anggota" class="rounded-lg bg-[#1E56A0] text-white px-3 py-1.5 text-xs font-bold">
                    ＋ Tambah Anggota
                </button>
            </div>
            <div id="anggota-list" class="space-y-2">
                <div class="grid sm:grid-cols-2 gap-2">
                    <input name="anggota_nim[]" placeholder="NIM anggota" class="rounded-lg border bg-white p-2.5 text-sm">
                    <input name="anggota_nama[]" placeholder="Nama anggota" class="rounded-lg border bg-white p-2.5 text-sm">
                </div>
            </div>
        </div>

        <div class="border-t my-7"></div>

        <h2 class="font-bold text-[#163172] mb-4">Berkas Persyaratan</h2>

        <div class="space-y-4">
            <label class="block text-sm font-semibold">
                Catatan / Jurnal Harian (PDF, maks. 10 MB)
                <input
                    type="file"
                    name="jurnal"
                    required
                    accept=".pdf"
                    class="mt-2 block w-full text-sm text-slate-600 border rounded-xl p-2 bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1E56A0]/10 file:text-[#1E56A0] hover:file:bg-[#1E56A0]/20 cursor-pointer"
                >
            </label>

            <label class="block text-sm font-semibold">
                SK Asisten Praktikum (PDF/JPG/PNG, maks. 10 MB)
                <input
                    type="file"
                    name="sk"
                    required
                    accept=".pdf,.jpg,.jpeg,.png"
                    class="mt-2 block w-full text-sm text-slate-600 border rounded-xl p-2 bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1E56A0]/10 file:text-[#1E56A0] hover:file:bg-[#1E56A0]/20 cursor-pointer"
                >
            </label>

            <label class="block text-sm font-semibold">
                Sertifikat Fakultas / Foto Bukti (PDF/JPG/PNG, maks. 5 MB)
                <input
                    type="file"
                    name="foto"
                    required
                    accept=".pdf,image/*"
                    class="mt-2 block w-full text-sm text-slate-600 border rounded-xl p-2 bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#1E56A0]/10 file:text-[#1E56A0] hover:file:bg-[#1E56A0]/20 cursor-pointer"
                >
            </label>

            <label class="block text-sm font-semibold">
                Catatan
                <textarea name="catatan" rows="3" class="mt-2 w-full border rounded-xl p-3" placeholder="Tambahkan catatan jika diperlukan">{{ old('catatan') }}</textarea>
            </label>
        </div>

        <button class="mt-6 bg-[#1E56A0] hover:bg-[#163172] text-white rounded-xl px-6 py-3 font-bold">
            Kirim Pengajuan
        </button>
    </form>

    <script>
        (function () {
            const jenis = document.getElementById('jenis_pengajuan');
            const section = document.getElementById('anggota-section');
            const list = document.getElementById('anggota-list');
            const addBtn = document.getElementById('tambah-anggota');

            function syncVisibility() {
                section.classList.toggle('hidden', jenis.value !== 'Kelompok');
            }
            jenis.addEventListener('change', syncVisibility);
            syncVisibility();

            addBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'grid sm:grid-cols-2 gap-2';
                row.innerHTML = '<input name="anggota_nim[]" placeholder="NIM anggota" class="rounded-lg border bg-white p-2.5 text-sm"><input name="anggota_nama[]" placeholder="Nama anggota" class="rounded-lg border bg-white p-2.5 text-sm">';
                list.appendChild(row);
            });
        })();
    </script>
@endsection