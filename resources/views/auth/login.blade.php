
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

<body class="min-h-screen bg-[#F6F6F6] font-['Plus_Jakarta_Sans'] flex items-center justify-center p-5">

    <div class="w-full max-w-5xl grid md:grid-cols-2 bg-white rounded-[30px] overflow-hidden shadow-xl">

        <!-- Bagian Kiri -->
        <div class="hidden md:flex bg-[#163172] p-12 text-white flex-col justify-between">

            <div>
                <div class="text-3xl font-extrabold">
                    SIPERTA<span class="text-[#D6E4F0]">.</span>
                </div>

                <p class="mt-2 text-blue-200 text-sm">
                    Sistem Informasi Pengajuan Sertifikat Asisten Praktikum
                </p>
            </div>

            <div>
                <div class="text-4xl font-bold leading-tight">
                    Satu platform<br>
                    untuk proses<br>
                    yang lebih mudah.
                </div>

                <p class="mt-5 text-blue-200">
                    Kelola, ajukan, dan pantau sertifikat asisten praktikum dalam satu sistem.
                </p>
            </div>

            <div class="text-xs text-blue-200">
                © {{ date('Y') }} SIPERTA
            </div>

        </div>

        <!-- Bagian Kanan -->
        <div class="p-8 sm:p-12">

            <div class="md:hidden text-2xl font-extrabold text-[#163172] mb-8">
                SIPERTA.
            </div>

            <p class="text-sm font-bold text-[#1E56A0]">
                SELAMAT DATANG
            </p>

            <h1 class="text-3xl font-extrabold text-[#163172] mt-2">
                Login Akun
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Masuk menggunakan akun yang telah terdaftar.
            </p>

            @if($errors->any())
                <div class="mt-5 bg-red-50 text-red-600 rounded-xl p-3 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form Login -->
            <form
                action="{{ route('login.proses') }}"
                method="POST"
                class="mt-8 space-y-5"
            >
                @csrf

                <label class="block text-sm font-semibold">
                    Email

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="nama@student.univ.id"
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-[#F6F6F6] px-4 py-3 outline-none focus:ring-2 focus:ring-[#1E56A0]"
                    >
                </label>

                <label class="block text-sm font-semibold">
                    Password

                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="mt-2 w-full rounded-xl border border-slate-200 bg-[#F6F6F6] px-4 py-3 outline-none focus:ring-2 focus:ring-[#1E56A0]"
                    >
                </label>

                <label class="flex items-center gap-2 text-sm text-slate-500">
                    <input
                        type="checkbox"
                        name="remember"
                        class="accent-[#1E56A0]"
                    >
                    Ingat saya
                </label>

                <button class="w-full rounded-xl bg-[#1E56A0] hover:bg-[#163172] text-white font-bold py-3 transition">
                    Masuk ke SIPERTA
                </button>

            </form>

            <!-- Dashboard Guest -->
            <div class="mt-8 border-t pt-6 text-center">

                <p class="text-sm text-slate-500">
                    Hanya ingin memantau pengajuan?
                </p>

                <a
                    href="{{ route('guest.dashboard') }}"
                    class="inline-block mt-2 text-sm font-bold text-[#1E56A0]"
                >
                    Lihat dashboard tamu →
                </a>

            </div>

        </div>

    </div>

</body>
</html>
