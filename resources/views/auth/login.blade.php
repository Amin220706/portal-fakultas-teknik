<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk Admin — Fakultas Teknik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex flex-col">
    <div class="h-1.5 w-full flex bg-primary">
        <div class="h-full w-1/4 bg-accent"></div>
    </div>

    <main class="flex-1 flex items-center justify-center px-5 py-10">
        <div class="w-full max-w-md flex flex-col gap-6">
            <div class="flex flex-col items-center text-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center rounded-[8px] bg-primary text-accent">
                    <span class="material-symbols-outlined text-[34px]" aria-hidden="true">engineering</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h1 class="font-display text-[26px] font-extrabold text-primary">Panel Admin Fakultas Teknik</h1>
                    <p class="text-sm text-on-surface-muted">Masuk menggunakan akun pengelola resmi</p>
                </div>
            </div>

            <div class="card p-6 sm:p-8 flex flex-col gap-5">
                @if (session('status'))
                    <p class="rounded-[8px] bg-success-container px-4 py-3 text-sm text-on-success" role="status">
                        {{ session('status') }}
                    </p>
                @endif

                @if ($errors->any())
                    <div class="rounded-[8px] bg-danger-container px-4 py-3 text-sm text-on-danger" role="alert">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5" x-data="{ showPassword: false }">
                    @csrf

                    <div>
                        <label for="email" class="label">Email Institusi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-[20px] text-outline pointer-events-none" aria-hidden="true">mail</span>
                            <input id="email" name="email" type="email" inputmode="email" autocomplete="username"
                                   value="{{ old('email') }}" required autofocus
                                   class="input pl-10 @error('email') !border-danger @enderror"
                                   placeholder="nama@institusi.ac.id">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="label">Kata Sandi</label>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined absolute left-3 text-[20px] text-outline pointer-events-none" aria-hidden="true">lock</span>
                            <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                                   autocomplete="current-password" required
                                   class="input pl-10 pr-11 @error('password') !border-danger @enderror"
                                   placeholder="Masukkan kata sandi">
                            <button type="button" @click="showPassword = !showPassword"
                                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-2.5 rounded p-1 text-outline hover:text-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                                <span class="material-symbols-outlined text-[20px]" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 cursor-pointer text-sm text-on-surface-muted">
                        <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}
                               class="rounded border-outline-variant text-primary focus:ring-primary">
                        Ingat sesi di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full py-3">
                        <span>Masuk ke Dashboard</span>
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                    </button>
                </form>

                <div class="pt-4 border-t border-outline-variant flex items-center justify-between gap-2">
                    <span class="text-xs text-on-surface-muted">Bukan pengelola portal?</span>
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-primary-container">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>

            <p class="text-center text-xs text-on-surface-muted">
                © 2026 Fakultas Teknik • Portal Resmi
            </p>
        </div>
    </main>
</body>
</html>
