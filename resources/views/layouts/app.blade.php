<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIPERTA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-[#F6F6F6] text-slate-800 font-['Plus_Jakarta_Sans'] print:bg-white">
    <div class="min-h-screen md:flex">
        <aside class="md:fixed md:inset-y-0 md:w-64 bg-[#163172] text-white p-6 flex flex-col print:hidden">
            <a href="{{ url('/') }}" class="text-2xl font-extrabold tracking-wide">
                SIPERTA<span class="text-[#D6E4F0]">.</span>
            </a>
            <p class="mt-1 text-xs text-blue-200">Sistem Informasi Pengajuan Sertifikat</p>

            <div class="mt-10 text-xs uppercase tracking-widest text-blue-200">Menu utama</div>
            <nav class="mt-3 space-y-2 text-sm">
                @php($role = session('role'))

                @if ($role === 'admin')
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.dashboard') }}">▦ &nbsp; Dashboard</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.pengajuan') }}">▤ &nbsp; Pengajuan</a>
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('admin.riwayat') }}">◷ &nbsp; Riwayat Pengajuan</a>
                    @foreach (['mahasiswa' => 'Data Mahasiswa', 'dosen' => 'Data Dosen', 'admin' => 'Data Admin', 'matakuliah' => 'Mata Kuliah'] as $k => $v)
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
                    <a class="block rounded-xl px-4 py-3 hover:bg-white/10" href="{{ route('guest.dashboard') }}">▦ &nbsp; Monitoring Pengajuan</a>
                @endif
            </nav>

            <div class="mt-auto pt-8">
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-xl border border-white/20 px-4 py-3 text-left text-sm hover:bg-white/10">
                            ↪ &nbsp; Keluar
                        </button>
                    </form>
                @else
                    <a class="block rounded-xl border border-white/20 px-4 py-3 text-sm" href="{{ route('login') }}">
                        Masuk
                    </a>
                @endauth
            </div>
        </aside>

        <main class="w-full md:ml-64 print:ml-0">
            <header class="h-20 bg-white border-b border-slate-100 flex items-center justify-between px-6 md:px-10 print:hidden">
                <div>
                    <p class="text-xs text-slate-400">Sistem Informasi Pengajuan Sertifikat Asisten Praktikum</p>
                    <h1 class="font-bold text-[#163172]">@yield('heading', 'Dashboard')</h1>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold">{{ auth()->user()->name ?? 'Pengunjung' }}</p>
                    <p class="text-xs text-slate-400 capitalize">{{ $role ?? 'guest' }}</p>
                </div>
            </header>

            <section class="p-6 md:p-10 max-w-7xl mx-auto print:p-0 print:max-w-none">
                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-50 text-green-700 px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 text-red-700 px-4 py-3 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>