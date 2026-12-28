<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Manajemen Pengguna — Fakultas Teknik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex flex-col">
    <div class="h-1.5 w-full flex bg-primary">
        <div class="h-full w-1/4 bg-accent"></div>
    </div>

    <header class="bg-primary text-white">
        <div class="container-page flex flex-wrap items-center justify-between gap-4 py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <span class="material-symbols-outlined text-[24px] text-accent" aria-hidden="true">engineering</span>
                <span class="font-display text-base font-extrabold">Panel Admin Fakultas Teknik</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 rounded-[8px] border border-white/25 px-3 py-2 text-xs font-semibold hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="container-page flex-1 py-10">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-accent">Hak akses admin</p>
                <h1 class="font-display text-[28px] font-extrabold text-primary">Manajemen Pengguna</h1>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn-outline !py-2 text-xs">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                Dashboard
            </a>
        </div>

        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-surface-low text-xs uppercase tracking-wide text-on-surface-muted">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama</th>
                            <th class="px-5 py-3 font-semibold">Email</th>
                            <th class="px-5 py-3 font-semibold">Peran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @forelse ($users as $item)
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $item->name }}</td>
                                <td class="px-5 py-3 text-on-surface-muted">{{ $item->email }}</td>
                                <td class="px-5 py-3">
                                    <span class="chip bg-accent-soft text-on-accent capitalize">{{ $item->role }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-on-surface-muted">Belum ada pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-outline-variant/60 px-5 py-3">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </main>
</body>
</html>
