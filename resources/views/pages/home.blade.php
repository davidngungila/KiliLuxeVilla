@extends('layouts.app')

@section('title', config('site.brand.name') . ' — Luxury 3-Bedroom Pool Villa at Ng’ambo, Lombeta Street')
@section('meta_description', config('site.brand.description'))

@php
    $brand = config('site.brand');
    $contact = config('site.contact');
    $stats = config('site.stats');
    $discover = config('site.discover');
    $escapes = config('site.escapes');
    $why = config('site.why');
    $testimonials = config('site.testimonials');
    $amenities = config('site.amenities');
@endphp

@section('content')
    {{-- Hero --}}
    <section class="relative isolate overflow-hidden">
        <div class="absolute inset-0">
            <x-villa-img prompt="Modern luxury villa exterior with a large private swimming pool, tropical garden and palm trees at golden hour, Mount Kilimanjaro faintly on the horizon, high-end architectural photography" size="landscape_16_9" alt="Kili Luxe Villa with private pool" class="h-full w-full object-cover" eager />
            <div class="absolute inset-0 bg-gradient-to-b from-brand-deep/75 via-brand-deep/45 to-brand-deep/90"></div>
        </div>

        <div class="container-x relative pt-20 pb-32 text-white sm:pt-28 sm:pb-40">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-4 py-1.5 text-[0.7rem] font-bold uppercase tracking-[0.18em] backdrop-blur">
                    <x-villa-icon name="star" class="h-3.5 w-3.5 text-gold" />
                    Guest favourite · Direct booking
                </span>

                <h1 class="mt-6 font-display text-4xl font-bold leading-[1.05] text-balance sm:text-6xl">
                    Your private luxury villa with a swimming pool in Moshi
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
                    Kili Luxe Villa is a fully air-conditioned <strong class="font-semibold text-white">3-bedroom</strong> retreat with its own private pool, a modern kitchen and a generous dining area — yours exclusively at Ng’ambo, Lombeta Street.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('booking') }}" class="btn btn-gold">Book the villa</a>
                    <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
                        Check dates on WhatsApp
                    </a>
                    <a href="{{ route('gallery') }}" class="btn btn-outline">View gallery</a>
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-white/75">
                    <span class="inline-flex items-center gap-2"><x-villa-icon name="pool" class="h-4 w-4 text-gold" /> Private pool</span>
                    <span class="inline-flex items-center gap-2"><x-villa-icon name="snow" class="h-4 w-4 text-gold" /> Full air conditioning</span>
                    <span class="inline-flex items-center gap-2"><x-villa-icon name="users" class="h-4 w-4 text-gold" /> Up to 6 guests</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Enquiry widget --}}
    <div class="relative z-10 -mt-24">
        <div class="container-x">
            <form action="{{ route('booking') }}" method="GET"
                  class="card grid gap-4 p-5 sm:p-6 lg:grid-cols-[1fr_1fr_1fr_1fr_auto] lg:items-end">
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="hero-checkin">Check-in</label>
                    <input id="hero-checkin" type="date" name="check_in" class="input" min="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="hero-checkout">Check-out</label>
                    <input id="hero-checkout" type="date" name="check_out" class="input" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="hero-adults">Adults</label>
                    <select id="hero-adults" name="adults" class="input">
                        @for ($i = 1; $i <= 6; $i++)
                            <option value="{{ $i }}" @selected($i === 2)>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="hero-children">Children</label>
                    <select id="hero-children" name="children" class="input">
                        @for ($i = 0; $i <= 4; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="btn btn-green w-full lg:w-auto">Check availability</button>
            </form>
            <p class="mt-3 text-center text-xs text-ink/50 lg:text-left">No booking fees · Free, no-obligation enquiry · Reply within 24 hours</p>
        </div>
    </div>

    {{-- Stats --}}
    <section class="container-x py-16">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($stats as $stat)
                <div class="card fade-up p-6 text-center">
                    <p class="font-display text-3xl font-bold text-brand sm:text-4xl">{{ $stat['value'] }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-ink/55">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Discover --}}
    <section class="bg-sand py-20">
        <div class="container-x">
            <x-section-head eyebrow="Everything you need" title="Discover Kili Luxe Villa"
                text="One private villa with all the comforts of home — and a few indulgences you will not want to leave behind." />

            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($discover as $item)
                    <div class="card group fade-up p-6">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand/10 text-brand transition group-hover:bg-brand group-hover:text-white">
                            <x-villa-icon :name="$item['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/65">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Intro --}}
    <section class="container-x py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="fade-up">
                <span class="eyebrow">A private home in Moshi</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">
                    Space, comfort and quiet — just for your group
                </h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    Forget squeezing into hotel rooms. At Kili Luxe Villa you get the whole house: three elegant bedrooms, a light-filled living area, a fully equipped kitchen and a dining table that brings everyone together.
                </p>
                <p class="mt-4 text-base leading-relaxed text-ink/70">
                    Step outside to your private swimming pool and tropical garden, the perfect spot for lazy afternoons and memorable evenings. Every room is air conditioned, so you stay cool and comfortable from morning to night.
                </p>

                <div class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach (array_slice($amenities, 0, 8) as $amenity)
                        <div class="flex items-center gap-3">
                            <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand/10 text-brand">
                                <x-villa-icon name="check" class="h-3.5 w-3.5" />
                            </span>
                            <span class="text-sm font-medium text-ink/80">{{ $amenity }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('villa') }}" class="btn btn-green">Explore the villa</a>
                    <a href="{{ route('rooms') }}" class="btn btn-ink-outline">See the bedrooms</a>
                </div>
            </div>

            <div class="fade-up grid grid-cols-2 gap-4">
                <div class="col-span-2 overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Elegant open-plan living and dining area of a luxury villa with warm neutral decor and large windows, air conditioning, bright daylight" size="landscape_4_3" alt="Living and dining area" class="h-64 w-full object-cover sm:h-72" />
                </div>
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Luxury master bedroom with a king size bed and soft cream linen, bright and airy, boutique villa interior" size="square" alt="Master bedroom" class="h-44 w-full object-cover sm:h-52" />
                </div>
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Private swimming pool with sun loungers and lush tropical plants beside a luxury villa, sunny day" size="square" alt="Swimming pool" class="h-44 w-full object-cover sm:h-52" />
                </div>
            </div>
        </div>
    </section>

    {{-- Escapes slider --}}
    <section class="bg-brand-deep py-20 text-white">
        <div class="container-x">
            <div class="flex items-end justify-between gap-6">
                <x-section-head eyebrow="Ways to stay" title="Popular escapes" light :center="false"
                    text="Choose a villa-only stay or add a little Kilimanjaro-region adventure to your visit." />
                <div class="hidden shrink-0 items-center gap-2 sm:flex">
                    <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-brand-deep" @click="document.getElementById('escapes').scrollBy({ left: -420, behavior: 'smooth' })" aria-label="Previous">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-brand-deep" @click="document.getElementById('escapes').scrollBy({ left: 420, behavior: 'smooth' })" aria-label="Next">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>

            <div id="escapes" class="no-scrollbar mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2">
                @foreach ($escapes as $escape)
                    <article class="card group w-[290px] shrink-0 snap-start overflow-hidden bg-white/5 ring-1 ring-white/10 sm:w-[340px]">
                        <div class="relative h-48 overflow-hidden">
                            <x-villa-img :prompt="$escape['prompt']" :url="$escape['image'] ?? null" size="landscape_4_3" :alt="$escape['title']" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                            <span class="absolute left-4 top-4 rounded-full bg-gold px-3 py-1 text-[0.65rem] font-bold uppercase tracking-[0.14em] text-brand-deep">{{ $escape['eyebrow'] }}</span>
                        </div>
                        <div class="p-6 text-white">
                            <p class="text-sm font-bold text-gold">{{ $escape['price'] }}</p>
                            <h3 class="mt-1 font-display text-lg font-bold">{{ $escape['title'] }}</h3>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-white/50">{{ $escape['route'] }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-white/70">{{ $escape['text'] }}</p>
                            <a href="{{ route('booking') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-gold transition hover:gap-3">
                                Enquire now
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why choose --}}
    <section class="container-x py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="fade-up overflow-hidden rounded-3xl shadow-card">
                <x-villa-img prompt="Guests relaxing by a private villa swimming pool with drinks, tropical garden and sunny sky, lifestyle travel photography" size="portrait_4_3" alt="Guests by the pool" class="h-full w-full object-cover" />
            </div>

            <div class="fade-up">
                <span class="eyebrow">Why guests choose us</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">
                    A villa, a pool and a host who cares
                </h2>
                <div class="mt-8 space-y-5">
                    @foreach ($why as $item)
                        <div class="flex gap-4">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand text-white">
                                <x-villa-icon name="check" class="h-5 w-5" />
                            </span>
                            <div>
                                <h3 class="font-display text-base font-bold text-ink">{{ $item['title'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-ink/65">{{ $item['text'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="bg-sand py-20">
        <div class="container-x">
            <x-section-head eyebrow="Genuine guest reviews" title="What our guests say"
                text="Warm words from families, couples and friends who have made Kili Luxe Villa their Moshi home." />

            <div class="no-scrollbar mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2">
                @foreach ($testimonials as $review)
                    <figure class="card w-[300px] shrink-0 snap-start p-6 sm:w-[360px]">
                        <div class="flex gap-0.5 text-gold">
                            @for ($i = 0; $i < $review['rating']; $i++)
                                <x-villa-icon name="star" class="h-4 w-4" />
                            @endfor
                        </div>
                        <blockquote class="mt-4 text-sm leading-relaxed text-ink/75">“{{ $review['text'] }}”</blockquote>
                        <figcaption class="mt-5 border-t border-black/5 pt-4">
                            <p class="font-display text-sm font-bold text-ink">{{ $review['name'] }}</p>
                            <p class="text-xs font-semibold uppercase tracking-wide text-gold-dark">{{ $review['source'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Location teaser --}}
    <section class="container-x py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="fade-up">
                <span class="eyebrow">Easy to find</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">
                    Ng’ambo, Lombeta Street — Moshi
                </h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    Kili Luxe Villa sits on Lombeta Street in Ng’ambo, a calm residential pocket of Moshi within easy reach of town, shops and restaurants. Look out for our roadside directional sign as you approach — and message us on WhatsApp if you would like us to guide you in.
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><x-villa-icon name="pin" class="h-5 w-5" /></span>
                        <div>
                            <p class="text-sm font-bold text-ink">{{ $contact['address'] }}</p>
                            <p class="text-sm text-ink/60">{{ $contact['city'] }}, {{ $contact['country'] }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><x-villa-icon name="phone" class="h-4 w-4" /></span>
                        <div>
                            <p class="text-sm font-bold text-ink">{{ $contact['phone'] }}</p>
                            <p class="text-sm text-ink/60">Call or message — we reply fast</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('location') }}" class="btn btn-green">Get directions</a>
                    <a href="{{ wa_url('Hello Kili Luxe Villa, please could you share directions to the villa?') }}" target="_blank" rel="noopener" class="btn btn-ink-outline">Ask on WhatsApp</a>
                </div>
            </div>

            <div class="fade-up overflow-hidden rounded-3xl shadow-card ring-1 ring-black/5">
                <iframe
                    title="Map of Kili Luxe Villa, Ng’ambo, Lombeta Street, Moshi"
                    class="h-80 w-full lg:h-[26rem]"
                    loading="lazy"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=37.31%2C-3.38%2C37.37%2C-3.29&layer=mapnik&marker={{ $contact['map_lat'] }}%2C{{ $contact['map_lng'] }}"
                ></iframe>
            </div>
        </div>
    </section>

    {{-- FAQ preview --}}
    <section class="bg-sand py-20">
        <div class="container-x grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <span class="eyebrow">Good to know</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">Frequently asked questions</h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">Everything you might want to ask before booking your stay at Kili Luxe Villa.</p>
                <a href="{{ route('faq') }}" class="btn btn-ink-outline mt-8">See all questions</a>
            </div>

            <div x-data="{ open: 0 }" class="space-y-3">
                @foreach (array_slice(config('site.faqs'), 0, 5) as $index => $faq)
                    <div class="card overflow-hidden">
                        <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left" @click="open = open === {{ $index }} ? null : {{ $index }}">
                            <span class="font-display text-base font-bold text-ink">{{ $faq['q'] }}</span>
                            <svg class="h-4 w-4 shrink-0 text-gold-dark transition" :class="{ 'rotate-180': open === {{ $index }} }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="open === {{ $index }}" x-collapse>
                            <p class="px-5 pb-5 text-sm leading-relaxed text-ink/70">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
