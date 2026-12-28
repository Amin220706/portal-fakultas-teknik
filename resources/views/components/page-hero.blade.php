@props(['eyebrow' => null, 'title', 'subtitle' => null])

<section class="relative overflow-hidden bg-primary text-white">
    <div class="absolute inset-0 opacity-[0.07]" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 28px 28px;"></div>
    <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-accent/20 blur-3xl"></div>
    <div class="absolute -left-16 bottom-0 h-56 w-56 rounded-full bg-white/5 blur-2xl"></div>
    <div class="container-page relative py-14 md:py-20">
        @if($eyebrow)
            <p class="inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.16em] text-accent">
                <span class="inline-block h-px w-8 bg-accent"></span>
                {{ $eyebrow }}
            </p>
        @endif
        <h1 class="mt-4 max-w-3xl font-display text-[34px] font-extrabold leading-tight tracking-tight text-white md:text-[44px]">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-5 max-w-2xl text-[16px] leading-7 text-white/75">{{ $subtitle }}</p>
        @endif
        @if(trim($slot))
            <div class="mt-6">{{ $slot }}</div>
        @endif
    </div>
    <div class="h-px w-full bg-gradient-to-r from-transparent via-accent/50 to-transparent"></div>
</section>
