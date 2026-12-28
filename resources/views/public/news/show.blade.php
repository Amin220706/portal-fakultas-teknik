@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt ?? '')

@section('content')
    <section class="bg-primary text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
        <div class="container-page relative py-12 md:py-16">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-sm text-white/65">
                <a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <a href="{{ route('news.index') }}" class="hover:text-white transition">Berita</a>
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
                <span class="text-white/90 line-clamp-1">{{ $article->title }}</span>
            </nav>
            <div class="mt-6 max-w-4xl">
                <span class="chip bg-accent text-on-accent">{{ $article->category ?: 'Berita' }}</span>
                <h1 class="mt-5 font-display text-[30px] font-extrabold leading-tight tracking-tight text-white md:text-[42px]">{{ $article->title }}</h1>
                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/75">
                    <span class="inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">calendar_today</span>
                        {{ $article->published_at?->locale('id')->translatedFormat('d F Y') }}
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">person</span>
                        {{ $article->author_name ?: $article->author?->name }}
                    </span>
                </div>
            </div>
        </div>
        <div class="h-px w-full bg-gradient-to-r from-transparent via-accent/50 to-transparent"></div>
    </section>

    <section class="section-pad bg-surface">
        <div class="container-page">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <article class="lg:col-span-8">
                    <div class="overflow-hidden rounded-[16px] bg-surface-high shadow-sm">
                        @if ($article->image_url)
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="w-full aspect-[16/9] object-cover">
                        @else
                            <div class="flex aspect-[16/9] w-full items-center justify-center bg-primary/5 text-primary/30">
                                <span class="material-symbols-outlined text-[56px]" aria-hidden="true">article</span>
                            </div>
                        @endif
                    </div>
                    <div class="mt-8 card p-7 md:p-10">
                        @if ($article->excerpt)
                            <p class="text-[17px] leading-8 text-on-surface font-medium border-l-4 border-accent pl-5">
                                {{ $article->excerpt }}
                            </p>
                        @endif
                        <div class="mt-8 space-y-5 text-[15px] leading-8 text-on-surface-muted">
                            @foreach (preg_split("/\n\s*\n/", trim($article->body)) as $paragraph)
                                @if(trim($paragraph) !== '')
                                    <p>{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        </div>
                        <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-outline-variant/60 pt-6">
                            <div class="flex items-center gap-2 text-sm text-on-surface-muted">
                                <span class="material-symbols-outlined text-[18px] text-accent" aria-hidden="true">sell</span>
                                Kategori: <span class="font-semibold text-primary">{{ $article->category ?: 'Berita' }}</span>
                            </div>
                            <a href="{{ route('news.index') }}" class="btn-outline !py-2">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                Kembali ke Daftar Berita
                            </a>
                        </div>
                    </div>
                </article>

                <aside class="lg:col-span-4">
                    <div class="sticky top-28 space-y-6">
                        <div class="card p-6">
                            <h2 class="font-display text-lg font-bold text-primary">Berita Lainnya</h2>
                            <div class="mt-5 space-y-5">
                                @foreach ($related as $item)
                                    <a href="{{ route('news.show', $item->slug) }}" class="group flex gap-4">
                                        @if ($item->image_url)
                                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="h-20 w-20 shrink-0 rounded-[10px] object-cover bg-surface-high">
                                        @else
                                            <span class="flex h-20 w-20 shrink-0 items-center justify-center rounded-[10px] bg-surface-high text-primary/30">
                                                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">article</span>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-semibold uppercase tracking-wide text-accent">{{ $item->category ?: 'Berita' }}</p>
                                            <h3 class="mt-1 text-sm font-semibold leading-5 text-primary group-hover:text-primary-container transition line-clamp-2">{{ $item->title }}</h3>
                                            <p class="mt-2 text-[12px] text-on-surface-muted">{{ $item->published_at?->locale('id')->translatedFormat('d M Y') }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="rounded-[16px] bg-primary p-6 text-white">
                            <p class="text-[12px] font-bold uppercase tracking-[0.14em] text-accent">Info Akademik</p>
                            <h3 class="mt-3 font-display text-xl font-bold text-white">Lihat informasi laboratorium</h3>
                            <p class="mt-2 text-sm leading-6 text-white/75">Cek direktori laboratorium dan jadwal peminjaman yang tersedia.</p>
                            <a href="{{ route('laboratories') }}" class="btn-accent mt-5 w-full">Buka Laboratorium</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
