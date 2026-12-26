@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'image',
    'crumb' => null,
])

<section class="relative isolate overflow-hidden">
    <div class="absolute inset-0">
        <x-villa-img :prompt="$image" size="landscape_16_9" alt="" class="h-full w-full object-cover" eager />
        <div class="absolute inset-0 bg-gradient-to-b from-brand-deep/80 via-brand-deep/60 to-brand-deep/80"></div>
    </div>

    <div class="container-x relative py-20 text-center text-white sm:py-28">
        <nav class="mb-5 flex items-center justify-center gap-2 text-xs font-semibold uppercase tracking-[0.18em] text-white/70">
            <a href="{{ route('home') }}" class="transition hover:text-gold">Home</a>
            <span class="text-gold">/</span>
            <span class="text-white">{{ $crumb ?? $title }}</span>
        </nav>

        @if ($eyebrow)
            <span class="eyebrow text-gold">{{ $eyebrow }}</span>
        @endif

        <h1 class="mt-3 font-display text-3xl font-bold leading-tight text-balance sm:text-5xl">{{ $title }}</h1>

        @if ($subtitle)
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/80">{{ $subtitle }}</p>
        @endif

        {{ $slot }}
    </div>
</section>
