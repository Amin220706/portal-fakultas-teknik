@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Slider --}}
    <section class="relative bg-primary text-white overflow-hidden" x-data="{ active: 0, total: Math.max(1, {{ $slides->count() }}), timer: null, start() { this.stop(); this.timer = setInterval(() => { this.active = (this.active + 1) % this.total }, 6000) }, stop() { if (this.timer) { clearInterval(this.timer); this.timer = null } } }" x-init="start()" @mouseenter="stop()" @mouseleave="start()">
        <div class="relative min-h-[560px] md:min-h-[620px]">
            @foreach ($slides as $i => $slide)
                <div class="absolute inset-0"
                     x-show="active === {{ $i }}"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @if($i !== 0) style="display:none" @endif>
                    <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="absolute inset-0 h-full w-full object-cover" @if($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-[#001535]/92 via-[#001535]/75 to-[#001535]/30"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#001535]/60 via-transparent to-[#001535]/20"></div>
                    <div class="container-page relative flex min-h-[560px] md:min-h-[620px] items-center py-16">
                        <div class="max-w-2xl">
                            <p class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.18em] text-accent">
                                <span class="inline-block h-px w-8 bg-accent"></span>
                                {{ $slide->eyebrow }}
                            </p>
                            <h1 class="mt-5 font-display text-[36px] font-extrabold leading-[1.12] tracking-tight text-white md:text-[48px] lg:text-[54px]">
                                {{ $slide->title }}
                            </h1>
                            <p class="mt-6 max-w-xl text-[16px] leading-7 text-white/80 md:text-[17px]">
                                {{ $slide->description }}
                            </p>
                            <div class="mt-8 flex flex-wrap items-center gap-4">
                                <a href="{{ $slide->primary_url }}" class="btn-accent">
                                    {{ $slide->primary_label }}
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </a>
                                <a href="{{ $slide->secondary_url }}" class="inline-flex items-center gap-2 rounded-[8px] border border-white/30 bg-white/5 px-5 py-2.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/10 hover:border-white/50">
                                    {{ $slide->secondary_label }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="absolute bottom-0 left-0 right-0 z-10">
            <div class="container-page pb-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    @foreach ($slides as $i => $slide)
                        <button type="button" @click="active = {{ $i }}; start()"
                                class="h-2.5 rounded-full transition-all duration-300"
                                :class="active === {{ $i }} ? 'w-8 bg-accent' : 'w-2.5 bg-white/40 hover:bg-white/70'"
                                aria-label="Ke slide {{ $i + 1 }}"></button>
                    @endforeach
                </div>
                <div class="hidden sm:flex items-center gap-2">
                    <button type="button" @click="active = (active - 1 + total) % total; start()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/5 text-white hover:bg-white/10 transition" aria-label="Slide sebelumnya">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_left</span>
                    </button>
                    <button type="button" @click="active = (active + 1) % total; start()" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/25 bg-white/5 text-white hover:bg-white/10 transition" aria-label="Slide berikutnya">
                        <span class="material-symbols-outlined" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    @if ($leader)
    <section class="section-pad bg-surface-lowest">
        <div class="container-page">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md">
                        <div class="absolute -left-4 -top-4 h-24 w-24 rounded-[16px] bg-accent/15"></div>
                        <div class="absolute -bottom-4 -right-4 h-32 w-32 rounded-[16px] border-2 border-accent/30"></div>
                        <div class="relative overflow-hidden rounded-[16px] bg-surface-high shadow-md">
                            @if ($leader['photo'])
                                <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="aspect-[4/5] w-full object-cover object-top" loading="lazy">
                            @else
                                <div class="flex aspect-[4/5] w-full items-center justify-center bg-primary/5 text-primary/30">
                                    <span class="material-symbols-outlined text-[64px]" aria-hidden="true">person</span>
                                </div>
                            @endif
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/90 to-transparent p-6 pt-16">
                                <p class="font-display text-lg font-bold text-white">{{ $leader['name'] }}</p>
                                <p class="text-sm text-accent">{{ $leader['title'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <x-section-title eyebrow="Sambutan Pimpinan" :title="'Mewujudkan Pendidikan Teknik yang Unggul dan Berdampak'" />
                    <div class="mt-6 space-y-4 text-[15px] leading-7 text-on-surface-muted">
                        <p>{{ $leader['greeting'] }}</p>
                    </div>
                    <div class="mt-8 rounded-[12px] border-l-4 border-accent bg-accent-soft/40 px-6 py-5">
                        <p class="font-display text-[17px] font-semibold italic leading-7 text-primary">“{{ $leader['quote'] }}”</p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('profile') }}" class="btn-primary">
                            Selengkapnya tentang Kami
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Berita Terbaru --}}
    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Berita Terbaru" title="Kabar dari Fakultas Teknik" subtitle="Informasi terkini seputar kegiatan akademik, prestasi, dan pengumuman fakultas." />
                <a href="{{ route('news.index') }}" class="btn-outline shrink-0 self-start md:self-auto">
                    Lihat Semua Berita
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($latestNews as $item)
                    <x-news-card :item="$item" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Pengumuman --}}
    <section id="pengumuman" class="section-pad bg-surface-lowest">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <x-section-title eyebrow="Pengumuman" title="Informasi Penting untuk Civitas Akademika" subtitle="Pengumuman resmi terkait kegiatan akademik, layanan, dan kemahasiswaan." />
                    <div class="mt-8 flex items-center gap-4 rounded-[12px] bg-primary p-5 text-white">
                        <div class="flex h-12 w-12 items-center justify-center rounded-[10px] bg-white/10 text-accent">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">campaign</span>
                        </div>
                        <div>
                            <p class="font-display font-bold">Pusat Informasi</p>
                            <p class="text-sm text-white/70">Selalu cek pengumuman terbaru.</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-8">
                    <div class="space-y-4">
                        @foreach ($announcements as $announcement)
                            <div class="card card-hover flex gap-5 p-5">
                                <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-[10px] bg-accent-soft text-on-accent">
                                    <span class="font-display text-lg font-extrabold leading-none">{{ $announcement->published_at->format('d') }}</span>
                                    <span class="mt-1 text-[10px] font-bold uppercase tracking-wide">{{ $announcement->published_at->locale('id')->translatedFormat('M') }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="chip bg-surface-low text-primary border border-outline-variant/60">{{ $announcement->category }}</span>
                                        <span class="text-[12px] text-on-surface-muted">{{ $announcement->published_at->locale('id')->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <h3 class="mt-2 font-display text-[16px] font-bold text-primary">{{ $announcement->title }}</h3>
                                    <p class="mt-1.5 text-sm leading-6 text-on-surface-muted">{{ $announcement->excerpt ?: $announcement->body }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Program Studi" title="Pilihan Program Studi" subtitle="Program studi yang dirancang untuk menghasilkan lulusan kompeten dan siap menghadapi tantangan industri." />
                <a href="{{ route('study-programs') }}" class="btn-outline shrink-0 self-start md:self-auto">
                    Semua Program Studi
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($studyPrograms as $program)
                    <div class="card card-hover group p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] bg-primary/5 text-primary ring-1 ring-primary/10 group-hover:bg-primary group-hover:text-accent transition-colors duration-150">
                                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $program->icon }}</span>
                            </div>
                            <span class="chip bg-accent-soft text-on-accent">{{ $program->degree }}</span>
                        </div>
                        <h3 class="mt-5 font-display text-[18px] font-bold text-primary">{{ $program->name }}</h3>
                        <p class="mt-2 text-sm leading-6 text-on-surface-muted">{{ $program->description }}</p>
                        <div class="mt-5 flex items-center gap-2 text-[12px] font-medium text-on-surface-muted">
                            <span class="material-symbols-outlined text-[16px] text-success" aria-hidden="true">verified</span>
                            Akreditasi {{ $program->accreditation }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="section-pad bg-surface-lowest">
        <div class="container-page">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Fasilitas" title="Fasilitas Penunjang Akademik" subtitle="Lingkungan belajar yang didukung sarana modern untuk kegiatan perkuliahan, praktikum, dan riset." />
                <a href="{{ route('facilities') }}" class="btn-outline shrink-0 self-start md:self-auto">
                    Lihat Semua Fasilitas
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($facilities as $facility)
                    <article class="card card-hover group overflow-hidden">
                        <div class="relative aspect-[4/3] overflow-hidden bg-surface-high">
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                            <div class="absolute inset-0 bg-gradient-to-t from-primary/50 via-transparent to-transparent"></div>
                            <div class="absolute bottom-4 left-4 flex h-10 w-10 items-center justify-center rounded-[10px] bg-white/90 text-primary shadow-sm">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">{{ $facility->icon }}</span>
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-display text-[17px] font-bold text-primary">{{ $facility->name }}</h3>
                            <p class="mt-2 text-sm leading-6 text-on-surface-muted">{{ $facility->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Testimoni --}}
    <section class="section-pad bg-primary text-white overflow-hidden relative">
        <div class="absolute inset-0 opacity-[0.05]" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 24px 24px;"></div>
        <div class="container-page relative">
            <x-section-title eyebrow="Testimoni" title="Suara dari Civitas dan Mitra" subtitle="Pengalaman alumni, mahasiswa, dan mitra industri bersama Fakultas Teknik." align="center" :light="true" />
            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach ($testimonials as $t)
                    <article class="rounded-[16px] border border-white/10 bg-white/5 p-7 backdrop-blur-sm">
                        <div class="flex items-center gap-1 text-accent">
                            @for ($s = 0; $s < 5; $s++)
                                <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1" aria-hidden="true">star</span>
                            @endfor
                        </div>
                        <p class="mt-5 text-[15px] leading-7 text-white/80">“{{ $t->quote }}”</p>
                        <div class="mt-6 flex items-center gap-4 border-t border-white/10 pt-5">
                            <img src="{{ $t->photo_url }}" alt="{{ $t->name }}" loading="lazy" class="h-12 w-12 rounded-full object-cover ring-2 ring-accent/40">
                            <div>
                                <p class="font-display text-sm font-bold text-white">{{ $t->name }}</p>
                                <p class="text-[12px] text-white/60">{{ $t->role }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[20px] bg-gradient-to-r from-primary to-primary-container px-8 py-12 md:px-12 md:py-14">
                <div class="absolute -right-10 -top-10 h-48 w-48 rounded-full bg-accent/15 blur-2xl"></div>
                <div class="relative flex flex-col gap-8 md:flex-row md:items-center md:justify-between">
                    <div class="max-w-2xl">
                        <p class="text-[12px] font-bold uppercase tracking-[0.16em] text-accent">Layanan Laboratorium</p>
                        <h2 class="mt-3 font-display text-[28px] font-extrabold leading-tight text-white md:text-[34px]">Butuh informasi laboratorium dan jadwal peminjaman?</h2>
                        <p class="mt-4 text-[15px] leading-7 text-white/75">Lihat direktori laboratorium Fakultas Teknik beserta jadwal peminjaman yang tersedia.</p>
                    </div>
                    <a href="{{ route('laboratories') }}" class="btn-accent shrink-0 self-start">
                        Buka Direktori Laboratorium
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
