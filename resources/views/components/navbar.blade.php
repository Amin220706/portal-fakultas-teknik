@props(['siteName' => 'Fakultas Teknik'])

@php
    $navItems = [
        ['label' => 'Beranda', 'url' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('profile'), 'active' => request()->routeIs('profile')],
        ['label' => 'Program Studi', 'url' => route('study-programs'), 'active' => request()->routeIs('study-programs')],
        ['label' => 'Fasilitas', 'url' => route('facilities'), 'active' => request()->routeIs('facilities')],
        ['label' => 'Berita', 'url' => route('news.index'), 'active' => request()->routeIs('news.*')],
        ['label' => 'Laboratorium', 'url' => route('laboratories'), 'active' => request()->routeIs('laboratories')],
    ];
@endphp

<header class="sticky top-0 z-50 bg-surface-lowest/95 backdrop-blur border-b border-outline-variant/60" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="h-1 w-full bg-gradient-to-r from-primary via-primary-container to-accent"></div>
    <div class="container-page">
        <div class="flex h-20 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-primary text-accent shadow-sm ring-1 ring-primary/10">
                    <span class="material-symbols-outlined text-[26px]" aria-hidden="true">account_balance</span>
                </div>
                <div class="leading-tight">
                    <p class="font-display text-[17px] font-extrabold tracking-tight text-primary">{{ $siteName }}</p>
                    <p class="text-[11px] font-medium tracking-wide text-on-surface-muted uppercase">Portal Resmi</p>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi utama">
                @foreach ($navItems as $item)
                    <a href="{{ $item['url'] }}"
                       class="relative rounded-[8px] px-3.5 py-2 text-sm font-medium transition-colors duration-150 {{ $item['active'] ? 'text-primary bg-primary/5' : 'text-on-surface-muted hover:text-primary hover:bg-surface-low' }}"
                       @if($item['active']) aria-current="page" @endif>
                        {{ $item['label'] }}
                        @if($item['active'])
                            <span class="absolute bottom-0 left-3.5 right-3.5 h-0.5 rounded-full bg-accent"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('news.index') }}" class="hidden md:inline-flex btn-accent !px-4 !py-2 text-[13px]">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                    Cari Berita
                </a>
                <button type="button"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-[8px] border border-outline-variant text-primary hover:bg-surface-low transition"
                        @click="open = !open"
                        :aria-expanded="open.toString()"
                        aria-controls="menu-mobile"
                        aria-label="Buka menu navigasi">
                    <span class="material-symbols-outlined" x-show="!open" aria-hidden="true">menu</span>
                    <span class="material-symbols-outlined" x-show="open" x-cloak aria-hidden="true">close</span>
                </button>
            </div>
        </div>
    </div>

    <div id="menu-mobile" class="lg:hidden border-t border-outline-variant/60 bg-surface-lowest" x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1"
         @click.outside="open = false">
        <nav class="container-page py-4 flex flex-col gap-1" aria-label="Navigasi mobile">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                   class="flex items-center justify-between rounded-[8px] px-4 py-3 text-sm font-medium {{ $item['active'] ? 'bg-primary text-white' : 'text-on-surface-muted hover:bg-surface-low hover:text-primary' }}"
                   @if($item['active']) aria-current="page" @endif>
                    <span>{{ $item['label'] }}</span>
                    @if($item['active'])
                        <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                    @endif
                </a>
            @endforeach
            <a href="{{ route('news.index') }}" class="mt-2 btn-accent w-full justify-center">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                Cari Berita
            </a>
        </nav>
    </div>
</header>
