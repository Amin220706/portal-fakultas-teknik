@extends('layouts.app')

@section('title', 'Fasilitas')
@section('meta_description', 'Fasilitas penunjang akademik Fakultas Teknik untuk kegiatan perkuliahan, praktikum, dan riset.')

@section('content')
    <x-page-hero eyebrow="Sarana & Prasarana" title="Fasilitas Fakultas" subtitle="Fasilitas penunjang yang mendukung kegiatan perkuliahan, praktikum, penelitian, dan pengembangan kompetensi mahasiswa." />

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach ($facilities as $facility)
                    <article class="card card-hover group overflow-hidden flex flex-col sm:flex-row">
                        <div class="relative sm:w-2/5 shrink-0 overflow-hidden bg-surface-high">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="h-56 w-full object-cover transition duration-500 group-hover:scale-[1.03] sm:h-full sm:min-h-[220px]">
                            @else
                                <div class="flex h-56 w-full items-center justify-center bg-primary/5 text-primary/30 sm:h-full sm:min-h-[220px]">
                                    <span class="material-symbols-outlined text-[40px]" aria-hidden="true">apartment</span>
                                </div>
                            @endif
                        </div>
                        <div class="flex flex-1 flex-col p-6 sm:p-7">
                            <div class="flex h-11 w-11 items-center justify-center rounded-[10px] bg-primary/5 text-primary ring-1 ring-primary/10">
                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $facility->icon }}</span>
                            </div>
                            <h2 class="mt-4 font-display text-[20px] font-bold text-primary">{{ $facility->name }}</h2>
                            <p class="mt-3 text-[14px] leading-7 text-on-surface-muted">{{ $facility->description }}</p>
                            <div class="mt-5 flex items-center gap-2 text-[12px] font-medium text-success">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                                Tersedia untuk civitas akademika
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pb-16 bg-surface">
        <div class="container-page">
            <div class="relative overflow-hidden rounded-[20px] bg-gradient-to-r from-primary to-primary-container px-8 py-10 md:px-12">
                <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-accent/15 blur-2xl"></div>
                <div class="relative flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="font-display text-[24px] font-extrabold text-white">Lihat juga fasilitas laboratorium</h2>
                        <p class="mt-2 text-sm leading-6 text-white/75">Direktori laboratorium lengkap dengan informasi jadwal peminjaman.</p>
                    </div>
                    <a href="{{ route('laboratories') }}" class="btn-accent shrink-0 self-start">
                        Direktori Laboratorium
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
