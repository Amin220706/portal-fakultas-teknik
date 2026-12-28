@props(['eyebrow' => null, 'title', 'subtitle' => null, 'align' => 'left', 'light' => false])

@php
    $alignClass = $align === 'center' ? 'text-center mx-auto' : 'text-left';
    $lineClass = $align === 'center' ? 'mx-auto' : '';
@endphp

<div class="max-w-2xl {{ $alignClass }}">
    @if($eyebrow)
        <p class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.16em] {{ $light ? 'text-accent' : 'text-accent' }}">
            <span class="inline-block h-px w-8 {{ $light ? 'bg-accent' : 'bg-accent' }}"></span>
            {{ $eyebrow }}
            @if($align === 'center')<span class="inline-block h-px w-8 bg-accent"></span>@endif
        </p>
    @endif
    <h2 class="mt-3 font-display text-[28px] leading-tight font-extrabold tracking-tight md:text-[36px] {{ $light ? 'text-white' : 'text-primary' }}">
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="mt-4 text-[15px] leading-7 {{ $light ? 'text-white/75' : 'text-on-surface-muted' }}">{{ $subtitle }}</p>
    @endif
</div>
