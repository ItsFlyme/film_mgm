<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f9fc">
    <title>Lupa Password | Teater Film MGM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen bg-[#f7f9fc] font-sans text-slate-900">
    <div class="flex min-h-screen flex-col">
        <header class="relative z-10 flex h-14 items-center justify-between border-b border-slate-200/80 bg-white/70 px-5 sm:px-8 lg:px-14">
            <a href="{{ route('login') }}" class="flex items-center gap-3 text-slate-800 no-underline" aria-label="Kembali ke login">
                <span class="flex h-8 w-7 items-start justify-center overflow-hidden">
                    <img src="{{ asset('images/mgm-logo-light.png') }}" alt="" class="h-8 w-8 max-w-none object-cover object-top">
                </span>
                <span class="text-[11px] font-bold tracking-[.12em]">MUSEUM GUNUNGAPI MERAPI</span>
            </a>
            <a href="{{ route('login') }}" class="text-[11px] font-semibold text-slate-700 no-underline hover:text-red-600">Kembali ke login</a>
        </header>

        <main class="relative flex flex-1 items-center justify-center overflow-hidden px-4 py-10">
            <div class="pointer-events-none absolute inset-0 opacity-70" aria-hidden="true" style="background-image: linear-gradient(to right, rgba(226,232,240,.42) 1px, transparent 1px), linear-gradient(to bottom, rgba(226,232,240,.42) 1px, transparent 1px); background-size: 184px 238px;"></div>

            <section class="relative w-full max-w-[376px] overflow-hidden rounded-md border border-slate-200 bg-white px-6 pb-7 pt-6 shadow-[0_1px_3px_rgba(15,23,42,.03)] sm:px-[26px]">
                <div class="absolute inset-x-0 top-0 h-[3px] bg-red-600"></div>
                <div class="mb-4 rounded bg-red-50 px-2.5 py-1.5 font-mono text-[9px] font-semibold tracking-[.08em] text-red-600">
                    PEMULIHAN AKUN
                </div>
                <h1 class="text-[24px] font-bold leading-tight tracking-[-.045em] text-slate-900">Lupa password?</h1>
                <p class="mt-2 text-[11px] leading-[1.7] text-slate-500">Masukkan username dan kode pemulihan akun untuk membuat password baru.</p>

                @if(session('status'))
                    <div class="mt-4 rounded border border-green-200 bg-green-50 px-3 py-2 text-[11px] leading-[1.6] text-green-700" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mt-4 rounded border border-red-200 bg-red-50 px-3 py-2 text-[11px] text-red-700" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('password.recovery') }}" method="POST" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="username" class="mb-1.5 block text-[11px] font-semibold text-slate-800">Username</label>
                        <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus class="h-[42px] w-full rounded-md border border-slate-300 px-3 text-[12px] text-slate-800 outline-none placeholder:text-slate-400 focus:border-slate-500 focus:ring-2 focus:ring-slate-100" placeholder="Masukkan username">
                    </div>
                    <div>
                        <label for="recovery_code" class="mb-1.5 block text-[11px] font-semibold text-slate-800">Kode pemulihan</label>
                        <input id="recovery_code" name="recovery_code" type="password" autocomplete="off" required class="h-[42px] w-full rounded-md border border-slate-300 px-3 text-[12px] text-slate-800 outline-none placeholder:text-slate-400 focus:border-slate-500 focus:ring-2 focus:ring-slate-100" placeholder="Masukkan kode yang disimpan">
                    </div>
                    <div>
                        <label for="password" class="mb-1.5 block text-[11px] font-semibold text-slate-800">Password baru</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required class="h-[42px] w-full rounded-md border border-slate-300 px-3 text-[12px] text-slate-800 outline-none placeholder:text-slate-400 focus:border-slate-500 focus:ring-2 focus:ring-slate-100" placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-[11px] font-semibold text-slate-800">Konfirmasi password baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="h-[42px] w-full rounded-md border border-slate-300 px-3 text-[12px] text-slate-800 outline-none placeholder:text-slate-400 focus:border-slate-500 focus:ring-2 focus:ring-slate-100" placeholder="Ulangi password baru">
                    </div>

                    <button type="submit" class="flex h-[41px] w-full items-center justify-center gap-1.5 rounded-md bg-[#e3262d] px-4 text-[12px] font-bold text-white transition hover:bg-[#cc1f26] focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                        Atur ulang password
                        <span aria-hidden="true">→</span>
                    </button>
                </form>

                <p class="mt-5 border-t border-slate-200 pt-4 text-[10px] leading-[1.6] text-slate-500">
                    Kode pemulihan dibuat dari Pengaturan Akun saat Anda masih bisa login. Kode hanya dapat digunakan satu kali.
                </p>
            </section>
        </main>

        <footer class="pb-6 text-center font-mono text-[9px] font-medium tracking-[.08em] text-slate-400">
            {{ now()->year }} Museum Gunungapi Merapi · Sleman, Yogyakarta
        </footer>
    </div>
</body>

</html>
