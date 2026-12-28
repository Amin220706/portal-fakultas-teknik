@extends('layouts.app')

@section('title', 'Profil Fakultas')
@section('meta_description', 'Profil Fakultas Teknik: visi, misi, dan nilai-nilai yang menjadi landasan penyelenggaraan pendidikan teknik.')

@section('content')
    <x-page-hero eyebrow="Profil" title="Profil Fakultas Teknik" subtitle="Mengenal visi, misi, dan nilai yang menjadi landasan Fakultas Teknik dalam menyelenggarakan pendidikan, penelitian, dan pengabdian." />

    {{-- Sambutan / Tentang --}}
    <section class="section-pad bg-surface-lowest">
        <div class="container-page">
            <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="lg:col-span-5">
                    <div class="relative mx-auto max-w-md">
                        <div class="absolute -left-4 -top-4 h-24 w-24 rounded-[16px] bg-accent/15"></div>
                        <div class="relative overflow-hidden rounded-[16px] bg-surface-high shadow-md">
                            @if ($leader && $leader['photo'])
                                <img src="{{ $leader['photo'] }}" alt="{{ $leader['name'] }}" class="aspect-[4/5] w-full object-cover object-top" loading="lazy">
                            @else
                                <div class="flex aspect-[4/5] w-full items-center justify-center bg-primary/5 text-primary/30">
                                    <span class="material-symbols-outlined text-[64px]" aria-hidden="true">person</span>
                                </div>
                            @endif
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-primary/90 to-transparent p-6 pt-16">
                                <p class="font-display text-lg font-bold text-white">{{ $leader['name'] ?? 'Pimpinan Fakultas' }}</p>
                                <p class="text-sm text-accent">{{ $leader['title'] ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <x-section-title eyebrow="Tentang Fakultas" title="Membangun Generasi Insinyur yang Berintegritas" />
                    <div class="mt-6 space-y-4 text-[15px] leading-7 text-on-surface-muted">
                        @if ($leader)
                            <p>{{ $leader['greeting'] }}</p>
                        @endif
                        <p>Fakultas Teknik menyelenggarakan berbagai program studi di bidang rekayasa yang didukung oleh dosen berkualitas, kurikulum yang relevan, serta fasilitas pembelajaran dan laboratorium yang memadai. Kami mendorong mahasiswa untuk aktif dalam riset, inovasi, dan kegiatan pengabdian kepada masyarakat.</p>
                    </div>
                    <div class="mt-8 grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div class="rounded-[12px] border border-outline-variant/60 bg-surface-low p-4 text-center">
                            <p class="font-display text-2xl font-extrabold text-primary">{{ $studyProgramCount }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-muted">Program Studi</p>
                        </div>
                        <div class="rounded-[12px] border border-outline-variant/60 bg-surface-low p-4 text-center">
                            <p class="font-display text-2xl font-extrabold text-primary">{{ $laboratoryCount }}</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-muted">Laboratorium</p>
                        </div>
                        <div class="rounded-[12px] border border-outline-variant/60 bg-surface-low p-4 text-center">
                            <p class="font-display text-2xl font-extrabold text-primary">100%</p>
                            <p class="mt-1 text-xs font-medium text-on-surface-muted">Komitmen Mutu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi Misi --}}
    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                <div class="lg:col-span-5">
                    <div class="card h-full bg-primary text-white p-8 md:p-10 relative overflow-hidden">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-accent/15 blur-2xl"></div>
                        <div class="relative">
                            <div class="flex h-12 w-12 items-center justify-center rounded-[12px] bg-white/10 text-accent">
                                <span class="material-symbols-outlined text-[26px]" aria-hidden="true">visibility</span>
                            </div>
                            <p class="mt-6 text-[12px] font-bold uppercase tracking-[0.16em] text-accent">Visi</p>
                            <h2 class="mt-3 font-display text-[26px] font-extrabold leading-snug text-white md:text-[30px]">Visi Fakultas</h2>
                            <p class="mt-5 text-[16px] leading-8 text-white/85">“{{ $vision }}”</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="card h-full p-8 md:p-10">
                        <div class="flex h-12 w-12 items-center justify-center rounded-[12px] bg-accent-soft text-on-accent">
                            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">flag</span>
                        </div>
                        <p class="mt-6 text-[12px] font-bold uppercase tracking-[0.16em] text-accent">Misi</p>
                        <h2 class="mt-3 font-display text-[26px] font-extrabold leading-snug text-primary md:text-[30px]">Misi Fakultas</h2>
                        <ul class="mt-6 space-y-4">
                            @foreach ($missions as $i => $mission)
                                <li class="flex gap-4">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary text-xs font-bold text-white">{{ $i + 1 }}</span>
                                    <p class="pt-1 text-[15px] leading-7 text-on-surface-muted">{{ $mission }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Nilai --}}
    <section class="section-pad bg-surface-lowest">
        <div class="container-page">
            <x-section-title eyebrow="Nilai-Nilai" title="Nilai yang Kami Junjung" subtitle="Nilai-nilai ini menjadi pedoman dalam setiap kegiatan akademik dan pengelolaan fakultas." align="center" />
            <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($values as $value)
                    <div class="card card-hover p-6 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-[14px] bg-primary/5 text-primary ring-1 ring-primary/10">
                            <span class="material-symbols-outlined text-[28px]" aria-hidden="true">{{ $value['icon'] }}</span>
                        </div>
                        <h3 class="mt-5 font-display text-[18px] font-bold text-primary">{{ $value['title'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-on-surface-muted">{{ $value['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
