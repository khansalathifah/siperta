<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIPERTA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F6F6F6] text-slate-800 font-['Plus_Jakarta_Sans']">
    <div class="min-h-screen md:flex">
        <aside class="md:fixed md:inset-y-0 md:w-64 bg-[#163172] text-white p-6 flex flex-col">
            <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-wide">
                SIPERTA<span class="text-[#D6E4F0]">.</span>
            </a>
            <p class="mt-1 text-xs text-blue-200">Sistem Informasi Pengajuan Sertifikat</p>

            <div class="mt-10 text-xs uppercase tracking-widest text-blue-200">Menu utama</div>
            <nav class="mt-3 space-y-2 text-sm">
                @php
                    $role = session('role');
                @endphp

                @if ($role === 'admin')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.pengajuan') }}">▤ &nbsp; Pengajuan</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.riwayat') }}">◷ &nbsp; Riwayat Pengajuan</a>
                    @foreach (['mahasiswa' => 'Data Mahasiswa', 'dosen' => 'Data Dosen', 'admin' => 'Data Admin', 'matakuliah' => 'Mata Kuliah'] as $k =>$v)
                        <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.data', $k) }}">♧ &nbsp; {{ $v }}</a>
                    @endforeach
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('akun.profil') }}">♙ &nbsp; Profil Akun</a>
                @elseif ($role === 'dosen')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('dosen.dashboard') }}">▦ &nbsp; Dashboard</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('dosen.matakuliah') }}">▤ &nbsp; Mata Kuliah</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('dosen.pengajuan') }}">✓ &nbsp; Verifikasi Pengajuan</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('akun.profil') }}">♙ &nbsp; Profil Akun</a>
                @elseif ($role === 'mahasiswa')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('mahasiswa.dashboard') }}">▦ &nbsp; Dashboard</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('mahasiswa.pengajuan') }}">＋ &nbsp; Buat Pengajuan</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('mahasiswa.profil') }}">♙ &nbsp; Profil</a>
                @else
                    <a class="block rounded-xl px