<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title ?? 'Panel Admin' }} — Fakultas Teknik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Mulish:wght@700;800&family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0..1,0" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex" x-data="{ menu: false }" @keydown.escape.window="menu = false">
    <div class="fixed inset-0 z-30 bg-primary/50 lg:hidden" x-show="menu" x-cloak @click="menu = false"></div>

    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col justify-between bg-primary text-white transition-transform duration-200 lg:static lg:translate-x-0"
           :class="menu ? 'translate-x-0' : '-translate-x-full'">
        <div class="flex flex-col">
            <div class="flex items-center gap-3 border-b border-white/15 px-5 py-5">
                <div class="flex h-9 w-9 items-center justify-center rounded-[8px] bg-accent text-on-accent shrink-0">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">engineering</span>
                </div>
                <div class="leading-tight">
                    <p class="font-display text-base font-extrabold">Admin FT</p>
                    <p class="text-xs text-white/70">Panel Pengelola</p>
                </div>
            </div>

            @php
                $postClass = App\Models\Post::class;
                $menuItems = [
                    ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => route('admin.dashboard'), 'pattern' => 'admin.dashboard', 'model' => null],
                    ['label' => 'Hero Slider', 'icon' => 'slideshow', 'route' => route('admin.hero-slides.index'), 'pattern' => 'admin.hero-slides.*', 'model' => App\Models\HeroSlide::class],
                    ['label' => 'Sambutan', 'icon' => 'record_voice_over', 'route' => route('admin.leaders.index'), 'pattern' => 'admin.leaders.*', 'model' => App\Models\Page::class],
                    ['label' => 'Visi & Misi', 'icon' => 'flag', 'route' => route('admin.vision-missions.index'), 'pattern' => 'admin.vision-missions.*', 'model' => App\Models\Page::class],
                    ['label' => 'Berita', 'icon' => 'article', 'route' => route('admin.news.index'), 'pattern' => 'admin.news.*', 'model' => $postClass],
                    ['label' => 'Pengumuman', 'icon' => 'campaign', 'route' => route('admin.announcements.index'), 'pattern' => 'admin.announcements.*', 'model' => $postClass],
                    ['label' => 'Program Studi', 'icon' => 'school', 'route' => route('admin.study-programs.index'), 'pattern' => 'admin.study-programs.*', 'model' => App\Models\StudyProgram::class],
                    ['label' => 'Fasilitas', 'icon' => 'apartment', 'route' => route('admin.facilities.index'), 'pattern' => 'admin.facilities.*', 'model' => App\Models\Facility::class],
                    ['label' => 'Testimoni', 'icon' => 'format_quote', 'route' => route('admin.testimonials.index'), 'pattern' => 'admin.testimonials.*', 'model' => App\Models\Testimonial::class],
                    ['label' => 'Tautan', 'icon' => 'link', 'route' => route('admin.site-links.index'), 'pattern' => 'admin.site-links.*', 'model' => App\Models\SiteLink::class],
                    ['label' => 'Laboratorium', 'icon' => 'science', 'route' => route('admin.laboratories.index'), 'pattern' => 'admin.laboratories.*', 'model' => App\Models\Laboratory::class],
                    ['label' => 'Jadwal Peminjaman', 'icon' => 'calendar_month', 'route' => route('admin.lab-schedules.index'), 'pattern' => 'admin.lab-schedules.*', 'model' => App\Models\LabSchedule::class],
                    ['label' => 'Pengguna', 'icon' => 'group', 'route' => route('admin.users.index'), 'pattern' => 'admin.users.*', 'model' => App\Models\User::class],
                ];
            @endphp

            <nav aria-label="Menu Admin" class="flex flex-col gap-1 overflow-y-auto p-3">
                @foreach ($menuItems as $item)
                    @if ($item['model'] === null || Gate::allows('viewAny', $item['model']))
                        <a href="{{ $item['route'] }}"
                           class="flex items-center gap-3 rounded-[8px] px-3.5 py-2.5 text-sm font-medium transition-colors {{ request()->routeIs($item['pattern']) ? 'bg-accent text-on-accent' : 'text-white/85 hover:bg-white/10 hover:text-white' }}"
                           @if (request()->routeIs($item['pattern'])) aria-current="page" @endif>
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        <div class="flex flex-col gap-3 border-t border-white/15 p-4">
            <div class="flex items-center gap-3 px-1">
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 font-display text-sm font-bold text-accent">
                    {{ Str::of(auth()->user()?->name ?? 'A')->initials() }}
                </div>
                <div class="min-w-0 leading-tight">
                    <p class="truncate text-sm font-semibold">{{ auth()->user()?->name }}</p>
                    <p class="text-xs capitalize text-accent">{{ auth()->user()?->role }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex-1 rounded-[8px] border border-white/25 px-3 py-2 text-center text-xs font-medium text-white/90 hover:bg-white/10">Lihat Website</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-[8px] border border-white/25 px-3 py-2 text-white/90 hover:bg-white/10" aria-label="Keluar">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-4 border-b border-outline-variant bg-surface-lowest px-5 py-4 md:px-8">
            <div class="flex items-center gap-3">
                <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-[8px] border border-outline-variant text-primary lg:hidden" @click="menu = true" aria-label="Buka menu admin">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
                </button>
                <div class="flex min-w-0 flex-col">
                    <h1 class="truncate font-display text-xl font-extrabold text-primary md:text-2xl">{{ $title ?? 'Dashboard Admin' }}</h1>
                    @if (! empty($subtitle))
                        <p class="truncate text-xs text-on-surface-muted md:text-sm">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2">
                @yield('header-actions')
            </div>
        </header>

        <main class="flex-1 p-5 md:p-8">
            @if (session('status'))
                <div class="mb-5 rounded-[8px] bg-success-container px-4 py-3 text-sm text-on-success" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-[8px] bg-danger-container px-4 py-3 text-sm text-on-danger" role="alert">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
