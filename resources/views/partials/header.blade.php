@php
    $brand = config('site.brand');
    $contact = config('site.contact');
    $nav = config('site.nav');
    $route = current_route();
@endphp

<div x-data="mobileNav" class="contents">
    <header
        x-data="{ scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 24"
        :class="{ 'shadow-soft': scrolled }"
        class="sticky top-0 z-50 border-b border-black/5 bg-cream/95 backdrop-blur transition-shadow duration-300"
    >
        <div class="container-x flex items-center justify-between gap-4 py-3">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ $brand['name'] }} home">
                <span class="grid h-11 w-11 place-items-center rounded-full border-2 border-gold bg-brand-deep font-display text-sm font-bold text-gold">
                    KLV
                </span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold tracking-wide text-ink sm:text-lg">{{ $brand['name'] }}</span>
                    <span class="block text-[0.62rem] font-semibold uppercase tracking-[0.24em] text-gold-dark">Luxury Pool Villa</span>
                </span>
            </a>

            {{-- Desktop navigation --}}
            <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary">
                @foreach ($nav as $item)
                    @if (! empty($item['children']))
                        <div class="group relative">
                            <button type="button"
                                    class="nav-link inline-flex items-center gap-1.5 {{ $route === $item['route'] ? 'is-active' : '' }}">
                                {{ $item['label'] }}
                                <svg class="h-3.5 w-3.5 text-gold-dark transition group-hover:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div class="invisible absolute left-0 top-full z-10 pt-4 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                                <div class="grid w-[40rem] grid-cols-[1.15fr_1fr] overflow-hidden rounded-2xl border border-black/5 bg-white shadow-card">
                                    {{-- Column 1 — links with descriptions --}}
                                    <div class="p-5">
                                        <p class="eyebrow">{{ $item['label'] }}</p>
                                        <div class="mt-3 space-y-1">
                                            @foreach ($item['children'] as $child)
                                                <a href="{{ route($child['route']) }}{{ $child['hash'] ?? '' }}"
                                                   class="block rounded-xl px-3.5 py-2.5 transition hover:bg-sand">
                                                    <span class="block text-sm font-semibold text-ink">{{ $child['label'] }}</span>
                                                    @isset($child['desc'])
                                                        <span class="mt-0.5 block text-xs text-ink/55">{{ $child['desc'] }}</span>
                                                    @endisset
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>

                                    {{-- Column 2 — featured content --}}
                                    @isset($item['feature'])
                                        <div class="border-l border-black/5 bg-sand p-5">
                                            <div class="overflow-hidden rounded-xl">
                                                <img src="{{ $item['feature']['image'] }}" alt="{{ $item['feature']['title'] }}"
                                                     class="h-32 w-full object-cover" loading="lazy">
                                            </div>
                                            <p class="mt-3 font-display text-sm font-bold text-ink">{{ $item['feature']['title'] }}</p>
                                            <p class="mt-1 text-xs leading-relaxed text-ink/65">{{ $item['feature']['text'] }}</p>
                                            <div class="mt-3 space-y-2">
                                                <a href="{{ route('booking') }}" class="btn btn-green w-full py-2.5 text-xs">Book your stay</a>
                                                <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full py-2.5 text-xs">Chat on WhatsApp</a>
                                            </div>
                                        </div>
                                    @endisset
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route($item['route']) }}"
                           class="nav-link {{ $route === $item['route'] ? 'is-active' : '' }}">
                            {{ $item['label'] }}
                        </a>
                    @endif
                @endforeach
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-2.5">
                <a href="{{ tel_url() }}" class="hidden items-center gap-2 text-sm font-bold text-ink transition hover:text-brand xl:inline-flex">
                    <svg class="h-4 w-4 text-brand" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.24 11.4 11.4 0 003.6.58 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.4 11.4 0 00.58 3.6 1 1 0 01-.25 1z"/></svg>
                    {{ $contact['phone'] }}
                </a>

                <a href="{{ route('booking') }}" class="btn btn-gold hidden sm:inline-flex">Book Now</a>

                <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-black/10 text-ink lg:hidden"
                        @click="toggle()"
                        aria-label="Open menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/></svg>
                </button>
            </div>
        </div>
    </header>

    @include('partials.mobile-menu')
</div>
