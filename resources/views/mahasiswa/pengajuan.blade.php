@extends('layouts.app')

@section('title', 'Buat Pengajuan')
@section('heading', 'Form Pengajuan Sertifikat')

@section('content')
    <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data" class="max-w-3xl bg-white rounded-2xl border p-6 md:p-8">
        @csrf

        <div class="grid sm:grid-cols-2 gap-5">
            <label class="text-sm font-semibold">
                Mata Kuliah
                <select name="mata_kuliah_id" required class="mt-2 w-full border rounded-xl p-3">
                    <option value="">Pilih mata kuliah</option>
                    @foreach ($matkul as $m)
                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                    @endforeach
                </select>
            </label>

            <label class="text-sm font-semibold">
                Semester
                <input type="number" min="1" max="14" name="semester" required class="mt-2 w-full border rounded-xl p-3" placeholder="Contoh: 5">
            </label>

            <label class="text-sm font-semibold sm:col-span-2">
                Tahun Akademik
                <input name="tahun_akademik" required placeholder="2026/2027" class="mt-2 w-full border rounded-xl p-3">
            </label>
        </div>

        <div class="border-t my-7"></div>

        <h2 class="font-bold text-[#163172] mb-4">Berkas Persyaratan</h2>

        <div class="space-y-4">
            <label class="block text-sm font-semibold">
                Jurnal Harian (PDF, maks. 10 MB)
                <input type="file" name="jurnal" required accept=".pdf" class="mt-2 block w-full text-sm">
            </label>

            <label class="block text-sm font-semibold">
                SK (PDF/JPG/PNG, maks. 10 MB)
                <input type="file" name="sk" required accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-sm">
            </label>

            <label class="block text-sm font-semibold">
                Foto Bukti (JPG/PNG, maks. 5 MB)
                <input type="file" name="foto" required accept="image/*" class="mt-2 block w-full text-sm">
            </label>

            <label class="block text-sm font-semibold">
                Catatan
                <textarea name="catatan" rows="3" class="mt-2 w-full border rounded-xl p-3" placeholder="Tambahkan catatan jika diperlukan"></textarea>
            </label>
        </div>

        <button class="mt-6 bg-[#1E56A0] hover:bg-[#163172] text-white rounded-xl px-6 py-3 font-bold">
            Kirim Pengajuan
        </button>
    </form>
@endsection