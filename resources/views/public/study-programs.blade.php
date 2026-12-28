@extends('layouts.app')

@section('title', 'Program Studi')
@section('meta_description', 'Daftar program studi di Fakultas Teknik beserta deskripsi dan status akreditasinya.')

@section('content')
    <x-page-hero eyebrow="Akademik" title="Program Studi" subtitle="Pilihan program studi di Fakultas Teknik yang dirancang untuk menghasilkan lulusan kompeten, berkarakter, dan siap berkontribusi di dunia profesional." />

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-primary">{{ count($studyPrograms) }} Program Studi</p>
                    <p class="mt-1 text-sm text-on-surface-muted">Temukan program studi yang sesuai dengan minat dan tujuan karier Anda.</p>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($studyPrograms as $program)
                    <article class="card card-hover group flex h-full flex-col p-7">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex h-14 w-14 items-center justify-center rounded-[14px] bg-primary/5 text-primary ring-1 ring-primary/10 group-hover:bg-primary group-hover:text-accent transition-colors duration-150">
                                <span class="material-symbols-outlined text-[30px]" aria-hidden="true">{{ $program['icon'] }}</span>
                            </div>
                            <span class="chip bg-accent-soft text-on-accent">{{ $program['degree'] }}</span>
                        </div>
                        <h2 class="mt-6 font-display text-[20px] font-bold text-primary">{{ $program['name'] }}</h2>
                        <p class="mt-3 flex-1 text-[14px] leading-7 text-on-surface-muted">{{ $program['description'] }}</p>
                        <div class="mt-6 flex items-center justify-between gap-4 border-t border-outline-variant/50 pt-5">
                            <span class="inline-flex items-center gap-2 text-[12px] font-semibold text-success">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                                Akreditasi {{ $program['accreditation'] }}
                            </span>
                            <span class="text-[12px] text-on-surface-muted">Program {{ $program['degree'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pb-16 bg-surface">
        <div class="container-page">
            <div class="rounded-[16px] border border-outline-variant/60 bg-surface-lowest p-8 md:p-10 flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[12px] bg-accent-soft text-on-accent">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">info</span>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-primary">Ingin tahu lebih jauh?</h3>
                        <p class="mt-1 text-sm leading-6 text-on-surface-muted">Lihat fasilitas penunjang dan laboratorium yang mendukung kegiatan pembelajaran di Fakultas Teknik.</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('facilities') }}" class="btn-primary">Lihat Fasilitas</a>
                    <a href="{{ route('laboratories') }}" class="btn-outline">Lihat Laboratorium</a>
                </div>
            </div>
        </div>
    </section>
@endsection
