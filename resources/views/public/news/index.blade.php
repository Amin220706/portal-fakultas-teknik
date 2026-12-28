@extends('layouts.app')

@section('title', 'Berita')
@section('meta_description', 'Berita dan informasi terbaru dari Fakultas Teknik.')

@section('content')
    <x-page-hero eyebrow="Informasi" title="Berita Fakultas" subtitle="Ikuti kabar terbaru seputar kegiatan akademik, prestasi, kerja sama, dan pengabdian Fakultas Teknik.">
        <form action="{{ route('news.index') }}" method="GET" class="max-w-2xl">
            <div class="flex flex-col gap-3 sm:flex-row">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-outline" aria-hidden="true">search</span>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari berita..." class="input !pl-11 !py-3 !bg-white/95 !border-white/20 focus:!border-accent focus:!ring-accent/30">
                </div>
                @if($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                @endif
                <button type="submit" class="btn-accent !py-3">Cari</button>
            </div>
        </form>
    </x-page-hero>

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('news.index', array_filter(['q' => $q])) }}"
                       class="chip border {{ $activeCategory === '' ? 'bg-primary text-white border-primary' : 'bg-surface-lowest text-on-surface-muted border-outline-variant/60 hover:border-primary/30 hover:text-primary' }}">
                        Semua
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('news.index', array_filter(['q' => $q, 'kategori' => $category])) }}"
                           class="chip border {{ $activeCategory === $category ? 'bg-primary text-white border-primary' : 'bg-surface-lowest text-on-surface-muted border-outline-variant/60 hover:border-primary/30 hover:text-primary' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
                <p class="text-sm text-on-surface-muted">
                    Menampilkan <span class="font-semibold text-primary">{{ $news->total() }}</span> berita
                    @if($q) untuk "<span class="font-medium text-primary">{{ $q }}</span>" @endif
                </p>
            </div>

            @if($news->count() > 0)
                <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($news as $item)
                        <x-news-card :item="$item" />
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $news->links() }}
                </div>
            @else
                <div class="mt-10 rounded-[16px] border border-dashed border-outline-variant bg-surface-lowest px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-surface-low text-outline">
                        <span class="material-symbols-outlined text-[30px]" aria-hidden="true">search_off</span>
                    </div>
                    <h2 class="mt-4 font-display text-xl font-bold text-primary">Berita tidak ditemukan</h2>
                    <p class="mt-2 text-sm text-on-surface-muted">Coba gunakan kata kunci lain atau hapus filter kategori.</p>
                    <a href="{{ route('news.index') }}" class="btn-primary mt-6">Lihat Semua Berita</a>
                </div>
            @endif
        </div>
    </section>
@endsection
