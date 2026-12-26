@props([
    'eyebrow' => null,
    'title',
    'text' => null,
    'center' => true,
    'light' => false,
])

<div class="{{ $center ? 'mx-auto max-w-2xl text-center' : 'max-w-2xl' }}">
    @if ($eyebrow)
        <span class="eyebrow {{ $light ? 'text-gold' : '' }}">{{ $eyebrow }}</span>
    @endif

    <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-balance sm:text-4xl {{ $light ? 'text-white' : 'text-ink' }}">
        {{ $title }}
    </h2>

    @if ($text)
        <p class="mt-4 text-base leading-relaxed {{ $light ? 'text-white/70' : 'text-ink/70' }}">{{ $text }}</p>
    @endif
</div>
