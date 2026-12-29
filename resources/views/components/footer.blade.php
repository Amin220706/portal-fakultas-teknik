@props(['siteName' => 'Fakultas Teknik', 'siteTagline' => '', 'address' => '', 'phone' => '', 'email' => '', 'links' => []])

<footer class="bg-primary text-white mt-auto">
    <div class="h-1 w-full bg-gradient-to-r from-accent via-[#e6c35a] to-accent/60"></div>
    <div class="container-page py-14">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-white/10 text-accent ring-1 ring-white/15">
                        <span class="material-symbols-outlined text-[26px]" aria-hidden="true">account_balance</span>
                    </div>
                    <div>
                        <p class="font-display text-lg font-extrabold tracking-tight text-white">{{ $siteName }}</p>
                        <p class="text-xs text-white/70">{{ $siteTagline }}</p>
                    </div>
                </div>
                <p class="mt-5 max-w-md text-sm leading-7 text-white/75">
                    Pusat informasi resmi Fakultas Teknik. Menyajikan profil, berita, pengumuman, program studi, fasilitas, dan layanan laboratorium bagi civitas akademika dan masyarakat.
                </p>
                <div class="mt-6 flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-accent">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">school</span>
                    </span>
                    <span class="text-sm text-white/70">Unggul &bull; Inovatif &bull; Berintegritas</span>
                </div>
            </div>

            <div class="lg:col-span-3">
                <h3 class="font-display text-sm font-bold uppercase tracking-[0.12em] text-accent">Tautan Cepat</h3>
                <ul class="mt-5 space-y-3 text-sm">
                    <li><a class="text-white/75 hover:text-white hover:translate-x-0.5 inline-block transition" href="{{ route('profile') }}">Profil Fakultas</a></li>
                    <li><a class="text-white/75 hover:text-white hover:translate-x-0.5 inline-block transition" href="{{ route('study-programs') }}">Program Studi</a></li>
                    <li><a class="text-white/75 hover:text-white hover:translate-x-0.5 inline-block transition" href="{{ route('news.index') }}">Berita & Pengumuman</a></li>
                    <li><a class="text-white/75 hover:text-white hover:translate-x-0.5 inline-block transition" href="{{ route('facilities') }}">Fasilitas</a></li>
                    <li><a class="text-white/75 hover:text-white hover:translate-x-0.5 inline-block transition" href="{{ route('laboratories') }}">Laboratorium</a></li>
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h3 class="font-display text-sm font-bold uppercase tracking-[0.12em] text-accent">Sistem Informasi</h3>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach ($links as $link)
                        <li>
                            <a class="group inline-flex items-center gap-2 text-white/75 hover:text-white transition" href="{{ $link['url'] }}">
                                <span class="material-symbols-outlined text-[16px] text-accent/80 group-hover:text-accent transition" aria-hidden="true">open_in_new</span>
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8 space-y-3 text-sm text-white/75">
                    <p class="flex items-start gap-3"><span class="material-symbols-outlined text-[18px] text-accent mt-0.5" aria-hidden="true">location_on</span><span>{{ $address }}</span></p>
                    <p class="flex items-center gap-3"><span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">call</span><span>{{ $phone }}</span></p>
                    <p class="flex items-center gap-3"><span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">mail</span><span>{{ $email }}</span></p>
                </div>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-3 py-5 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $siteName }}. Seluruh hak cipta dilindungi.</p>
            <div class="flex items-center gap-4">
                <p class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[14px] text-accent/70" aria-hidden="true">verified_user</span>Portal Resmi Institusi</p>
                @guest
                    <a href="{{ route('login') }}" class="text-white/55 underline-offset-4 hover:text-white hover:underline">Login Admin</a>
                @else
                    <a href="{{ route('admin.dashboard') }}" class="text-white/55 underline-offset-4 hover:text-white hover:underline">Dashboard</a>
                @endguest
            </div>
        </div>
    </div>
</footer>
