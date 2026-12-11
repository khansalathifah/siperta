<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — SIPERTA</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head><body class="min-h-screen flex items-center justify-center bg-[#ebe7f8] px-4 py-6 font-['Plus_Jakarta_Sans',sans-serif] text-[#1c192b]">
  <main class="w-full max-w-[430px] rounded-[32px] bg-gradient-to-br from-[#f3effd] to-[#e9e4f7] p-7 sm:p-9 shadow-[14px_14px_28px_rgba(163,152,204,0.45),-14px_-14px_28px_rgba(255,255,255,0.9)]">
    
    <!-- Header -->
    <header class="text-center mb-8">
      <div class="inline-flex items-center justify-center rounded-full bg-[#e6e1f5] px-4 py-1.5 mb-4 shadow-[inset_3px_3px_6px_rgba(163,152,204,0.45),inset_-3px_-3px_6px_rgba(255,255,255,0.9)]">
        <span class="text-xs font-bold tracking-wider uppercase text-[#6728d8]">SIPERTA</span>
      </div>
      <h1 class="text-[28px] sm:text-[30px] font-bold tracking-tight text-[#1c192b] mb-2">
        Login Akun
      </h1>
      <p class="text-sm text-[#6e6a85]">
        Gunakan email <span class="font-medium text-[#544f6b]">@student</span>, <span class="font-medium text-[#544f6b]">@dosen</span>, atau <span class="font-medium text-[#544f6b]">@admin</span>
      </p>
    </header>

    <!-- Alert Error -->
    @if ($errors->any())
      <div class="mb-5 rounded-2xl bg-red-100/80 px-4 py-3 text-center text-xs font-medium text-red-700 shadow-[inset_2px_2px_5px_rgba(185,28,28,0.12)]">
        {{ $errors->first() }}
      </div>
    @endif

    <!-- Form Login -->
    <form action="{{ route('login.proses') }}" method="POST" class="flex flex-col gap-4">
      @csrf

      <div>
        <input
          type="email"
          name="email"
          value="{{ old('email') }}"
          placeholder="Email"
          required
          autofocus
          autocomplete="email"
          class="w-full h-[54px] rounded-2xl bg-[#e6e1f5] px-5 text-[15px] font-medium text-[#1c192b] placeholder-[#8a869e] outline-none shadow-[inset_4px_4px_9px_rgba(163,152,204,0.45),inset_-4px_-4px_9px_rgba(255,255,255,0.9)] focus:ring-2 focus:ring-[#7c3aed]/40 transition"
        />
      </div>

      <div>
        <input
          type="password"
          name="password"
          placeholder="Password"
          required
          autocomplete="current-password"
          class="w-full h-[54px] rounded-2xl bg-[#e6e1f5] px-5 text-[15px] font-medium text-[#1c192b] placeholder-[#8a869e] outline-none shadow-[inset_4px_4px_9px_rgba(163,152,204,0.45),inset_-4px_-4px_9px_rgba(255,255,255,0.9)] focus:ring-2 focus:ring-[#7c3aed]/40 transition"
        />
      </div>

      <label class="inline-flex items-center gap-2.5 px-1 text-xs font-medium text-[#6e6a85] cursor-pointer select-none">
        <input
          type="checkbox"
          name="remember"
          class="h-4 w-4 rounded accent-[#6728d8] cursor-pointer"
        />
        <span>Ingat sesi masuk saya</span>
      </label>

      <button
        type="submit"
        class="mt-2 w-full h-[54px] rounded-[18px] bg-gradient-to-br from-[#8c46f8] to-[#6728d8] text-base font-semibold text-white shadow-[0_10px_22px_rgba(109,40,217,0.35),inset_0_1px_1px_rgba(255,255,255,0.35)] hover:brightness-105 active:scale-[0.985] transition cursor-pointer"
      >
        Login
      </button>
    </form>

  </main>
</body>
</html>