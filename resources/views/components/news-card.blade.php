@props(['item'])

<article class="card card-hover group flex h-full flex-col overflow-hidden">
    <a href="{{ route('news.show', $item->slug) }}" class="relative block aspect-[16/10] overflow-hidden bg-surface-high">
        @if ($item->image_url)
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        @else
            <div class="flex h-full w-full items-center justify-center bg-primary/5 text-primary/30">
                <span class="material-symbols-outlined text-[48px]" aria-hidden="true">article</span>
            </div>
        @endif
        <div class="absolute left-4 top-4">
            <span class="chip bg-primary text-white shadow-sm">{{ $item->category ?: 'Berita' }}</span>
        </div>
    </a>
    <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center gap-3 text-[12px] text-on-surface-muted">
            <span class="inline-flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[15px] text-accent" aria-hidden="true">calendar_today</span>
                {{ $item->published_at?->locale('id')->translatedFormat('d F Y') }}
            </span>
        </div>
        <h3 class="mt-3 font-display text-[18px] font-bold leading-snug text-primary">
            <a href="{{ route('news.show', $item->slug) }}" class="transition hover:text-primary-container focus:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded-sm">
                {{ $item->title }}
            </a>
        </h3>
        <p class="mt-3 text-sm leading-6 text-on-surface-muted line-clamp-3">{{ $item->excerpt }}</p>
        <div class="mt-5 pt-4 border-t border-outline-variant/50 flex items-center justify-between gap-4">
            <span class="text-[12px] text-on-surface-muted">{{ $item->author_name }}</span>
            <a href="{{ route('news.show', $item->slug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-primary hover:text-accent transition">
                Baca
                <span class="material-symbols-outlined text-[18px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
