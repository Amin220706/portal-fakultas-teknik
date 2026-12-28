@extends('layouts.app')
@use('App\Models\LabSchedule')

@section('title', 'Laboratorium')
@section('meta_description', 'Direktori laboratorium Fakultas Teknik dan informasi jadwal peminjaman laboratorium.')

@section('content')
    <x-page-hero eyebrow="Layanan Akademik" title="Direktori Laboratorium" subtitle="Informasi laboratorium Fakultas Teknik beserta jadwal peminjaman untuk mendukung kegiatan praktikum, penelitian, dan pembelajaran.">
        <form action="{{ route('laboratories') }}" method="GET" class="max-w-3xl">
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-outline" aria-hidden="true">search</span>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari laboratorium..." class="input !pl-11 !py-3 !bg-white/95 !border-white/20 focus:!border-accent focus:!ring-accent/30">
                </div>
                @if($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <button type="submit" class="btn-accent !py-3">Cari</button>
            </div>
        </form>
    </x-page-hero>

    {{-- Direktori --}}
    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <x-section-title eyebrow="Direktori" title="Laboratorium Fakultas Teknik" subtitle="Daftar laboratorium yang tersedia untuk mendukung kegiatan akademik dan riset." />
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('laboratories', array_filter(['q' => $q])) }}"
                       class="chip border {{ $activeCategory === '' ? 'bg-primary text-white border-primary' : 'bg-surface-lowest text-on-surface-muted border-outline-variant/60 hover:border-primary/30 hover:text-primary' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('laboratories', array_filter(['q' => $q, 'kategori' => $category])) }}"
                           class="chip border {{ $activeCategory === $category ? 'bg-primary text-white border-primary' : 'bg-surface-lowest text-on-surface-muted border-outline-variant/60 hover:border-primary/30 hover:text-primary' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            </div>

            @if($laboratories->count() > 0)
                <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($laboratories as $lab)
                        <article class="card card-hover group flex h-full flex-col overflow-hidden">
                            <div class="relative aspect-[16/10] overflow-hidden bg-surface-high">
                                @if ($lab->image_url)
                                    <img src="{{ $lab->image_url }}" alt="{{ $lab->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-primary/5 text-primary/30">
                                        <span class="material-symbols-outlined text-[48px]" aria-hidden="true">science</span>
                                    </div>
                                @endif
                                <div class="absolute left-4 top-4">
                                    <span class="chip bg-primary text-white shadow-sm">{{ $lab->category ?: 'Laboratorium' }}</span>
                                </div>
                                <div class="absolute right-4 top-4">
                                    <span class="chip bg-white/95 text-primary border border-outline-variant/50 shadow-sm">{{ $lab->code }}</span>
                                </div>
                            </div>
                            <div class="flex flex-1 flex-col p-6">
                                <h2 class="font-display text-[19px] font-bold leading-snug text-primary">{{ $lab->name }}</h2>
                                <p class="mt-2 text-sm leading-6 text-on-surface-muted">{{ $lab->description }}</p>

                                <dl class="mt-5 space-y-3 text-sm">
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">location_on</span>
                                        <div>
                                            <dt class="sr-only">Lokasi</dt>
                                            <dd class="text-on-surface-muted">{{ $lab->location }}</dd>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">groups</span>
                                        <div>
                                            <dt class="sr-only">Kapasitas</dt>
                                            <dd class="text-on-surface-muted">Kapasitas {{ $lab->capacity }} orang</dd>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <span class="material-symbols-outlined mt-0.5 text-[18px] text-accent" aria-hidden="true">person</span>
                                        <div>
                                            <dt class="sr-only">Penanggung jawab</dt>
                                            <dd class="text-on-surface-muted">{{ $lab->head }}</dd>
                                        </div>
                                    </div>
                                </dl>

                                @if ($lab->facilities)
                                    <div class="mt-5 border-t border-outline-variant/50 pt-4">
                                        <p class="text-[12px] font-semibold uppercase tracking-wide text-on-surface-muted">Fasilitas</p>
                                        <div class="mt-3 flex flex-wrap gap-2">
                                            @foreach ($lab->facilities as $facility)
                                                <span class="inline-flex items-center rounded-[6px] bg-surface-low px-2.5 py-1 text-[11px] font-medium text-on-surface-muted ring-1 ring-outline-variant/40">{{ $facility }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-10 rounded-[16px] border border-dashed border-outline-variant bg-surface-lowest px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-surface-low text-outline">
                        <span class="material-symbols-outlined text-[30px]" aria-hidden="true">science</span>
                    </div>
                    <h2 class="mt-4 font-display text-xl font-bold text-primary">Laboratorium tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-on-surface-muted">Coba kata kunci lain atau pilih kategori yang berbeda.</p>
                    <a href="{{ route('laboratories') }}" class="btn-primary mt-6">Lihat Semua Laboratorium</a>
                </div>
            @endif
        </div>
    </section>

    {{-- Jadwal Peminjaman --}}
    <section id="jadwal" class="section-pad bg-surface-lowest border-t border-outline-variant/50">
        <div class="container-page">
            <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
                <x-section-title eyebrow="Jadwal Peminjaman" title="Jadwal Penggunaan Laboratorium" subtitle="Informasi jadwal peminjaman laboratorium yang telah terdaftar. Untuk pengajuan, hubungi administrasi fakultas." />
                <div class="flex flex-wrap items-center gap-3 text-sm text-on-surface-muted">
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-success"></span>Disetujui</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-warning"></span>Menunggu</span>
                    <span class="inline-flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-danger"></span>Ditolak</span>
                </div>
            </div>

            <div class="mt-8 card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-surface-low border-b border-outline-variant/60">
                            <tr>
                                <th class="px-5 py-4 font-semibold text-primary">Laboratorium</th>
                                <th class="px-5 py-4 font-semibold text-primary">Kegiatan</th>
                                <th class="px-5 py-4 font-semibold text-primary">Peminjam</th>
                                <th class="px-5 py-4 font-semibold text-primary">Tanggal</th>
                                <th class="px-5 py-4 font-semibold text-primary">Waktu</th>
                                <th class="px-5 py-4 font-semibold text-primary">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/40 bg-surface-lowest">
                            @forelse ($schedules as $schedule)
                                @php
                                    $statusClass = match($schedule->status) {
                                        LabSchedule::STATUS_APPROVED => 'bg-success-container text-on-success',
                                        LabSchedule::STATUS_PENDING => 'bg-warning-container text-on-warning',
                                        LabSchedule::STATUS_REJECTED => 'bg-danger-container text-on-danger',
                                        default => 'bg-surface-low text-on-surface-muted',
                                    };
                                    $statusIcon = match($schedule->status) {
                                        LabSchedule::STATUS_APPROVED => 'check_circle',
                                        LabSchedule::STATUS_PENDING => 'schedule',
                                        LabSchedule::STATUS_REJECTED => 'cancel',
                                        default => 'info',
                                    };
                                @endphp
                                <tr class="hover:bg-surface-low/60 transition-colors">
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-primary">{{ $schedule->laboratory?->name }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-on-surface-muted">{{ $schedule->activity }}</td>
                                    <td class="px-5 py-4 text-on-surface-muted">{{ $schedule->borrower }}</td>
                                    <td class="px-5 py-4 text-on-surface-muted whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($schedule->date)->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-4 text-on-surface-muted whitespace-nowrap">{{ $schedule->time_range }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[12px] font-semibold {{ $statusClass }}">
                                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true" style="font-variation-settings:'FILL' 1">{{ $statusIcon }}</span>
                                            {{ $schedule->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-10 text-center text-sm text-on-surface-muted">Belum ada jadwal peminjaman untuk filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-4 text-[12px] text-on-surface-muted">* Jadwal yang ditampilkan diperbarui oleh admin melalui panel pengelola.</p>
        </div>
    </section>
@endsection
