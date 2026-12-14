<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login SIPERTA</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
</head>

<body class="min-h-screen font-['Plus_Jakarta_Sans']">

    <!-- Background -->
    <div class="fixed inset-0 -z-20">
        <img
            src="{{ asset('images/siperta-bg.webp') }}"
            alt="Background SIPERTA"
            class="w-full h-full object-cover"
        >
    </div>

    <!-- Overlay Background -->
    <div class="fixed inset-0 -z-10 bg-[#07152E]/55"></div>

    <!-- Main Container -->
    <main class="min-h-screen flex items-center justify-center px-6 py-10">

        <div class="w-full max-w-6xl grid md:grid-cols-[1.1fr_0.9fr] items-center gap-10 lg:gap-16">

            <!-- Bagian Kiri -->
            <section class="text-white flex flex-col justify-between min-h-[420px] py-5">

                <!-- Logo dan Deskripsi -->
                <div>
                    <div class="flex items-center gap-3.5">
                        <img
                            src="{{ asset('images/logo-siperta.png') }}"
                            alt="Logo SIPERTA"
                            class="h-11 sm:h-12 w-auto object-contain"
                        >
                        <h1 class="text-3xl sm:text-6xl font-extrabold tracking-tight">
                            SIPERTA
                        </h1>
                    </div>

                    <p class="mt-3 text-l sm:text-base text-blue-100 max-w-md leading-relaxed">
                        <span class="text-[#8DC8FF]">Sistem Informasi Pengajuan Sertifikat Asisten Praktikum</span>
                    </p>
                </div>

                <!-- Slogan -->
                <div class="my-12">
                    <h2 class="text-3xl sm:text-4xl lg:text-[54px] font-extrabold leading-[1.5] tracking-tight">
                        Pengajuan Sertifikat Sulit?<br>
                        Lewat website <span class="text-[#8DC8FF]">SIPERTA</span> semua pengajuannya mudah
                    </h2>
                </div>
            </section>

            <!-- Bagian Kanan: Login -->
            <section class="w-full max-w-md mx-auto md:ml-auto">

                <div class="bg-[#F6F6F6] rounded-[28px] p-7 sm:p-10 shadow-2xl">

                    <!-- Judul Login -->
                    <div class="mb-8">
                        <p class="text-sm font-bold text-[#1E56A0] tracking-wide">
                            SELAMAT DATANG
                        </p>

                        <h2 class="text-3xl font-extrabold text-[#163172] mt-2">
                            Login Akun
                        </h2>

                        <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                            Masuk menggunakan akun yang telah terdaftar.
                        </p>
                    </div>

                    <!-- Pesan Error -->
                    @if($errors->any())
                        <div class="mb-5 bg-red-50 border border-red-100 text-red-600 rounded-xl p-3 text-sm">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Form Login -->
                    <form
                        action="{{ route('login.proses') }}"
                        method="POST"
                        class="space-y-5"
                    >
                        @csrf

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-[#163172] mb-2">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="nama@student.univ.id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-[#163172] outline-none transition focus:border-[#1E56A0] focus:ring-2 focus:ring-[#1E56A0]/20"
                            >
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-semibold text-[#163172] mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                required
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-[#163172] outline-none transition focus:border-[#1E56A0] focus:ring-2 focus:ring-[#1E56A0]/20"
                            >
                        </div>

                        <!-- Remember Me -->
                        <div class="flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="remember"
                                id="remember"
                                class="w-4 h-4 accent-[#1E56A0] cursor-pointer"
                            >

                            <label for="remember" class="text-sm text-slate-500 cursor-pointer">
                                Ingat saya
                            </label>
                        </div>

                        <!-- Tombol Login -->
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-3.5 transition duration-300 shadow-md shadow-blue-900/10"
                        >
                            Masuk ke SIPERTA
                        </button>

                    </form>

                    <!-- Dashboard Guest -->
                    <div class="mt-8 pt-6 border-t border-slate-200 text-center">

                        <p class="text-sm text-slate-500">
                            Hanya ingin memantau pengajuan?
                        </p>

                        <a
                            href="{{ route('guest.dashboard') }}"
                            class="inline-block mt-2 text-sm font-bold text-[#1E56A0] hover:text-[#163172] transition"
                        >
                            Lihat dashboard tamu →
                        </a>

                    </div>

                </div>

                <!-- Copyright -->
                <p class="text-center text-xs text-white/70 mt-6">
                    © {{ date('Y') }} SIPERTA. All rights reserved.
                </p>

            </section>

        </div>

    </main>

</body>
</html>