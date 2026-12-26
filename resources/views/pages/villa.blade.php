@extends('layouts.app')

@section('title', 'The Villa — ' . config('site.brand.name'))
@section('meta_description', 'Discover Kili Luxe Villa: a fully air-conditioned 3-bedroom luxury villa with a private swimming pool, kitchen, dining area and tropical garden at Ng’ambo, Lombeta Street, Moshi.')

@php
    $brand = config('site.brand');
    $amenities = config('site.amenities');
    $rooms = config('site.rooms');
    $why = config('site.why');
    $discover = config('site.discover');
@endphp

@section('content')
    <x-page-hero
        crumb="The Villa"
        eyebrow="About the villa"
        title="A private villa designed for easy, elegant living"
        subtitle="Three bedrooms, a private swimming pool and full air conditioning — Kili Luxe Villa is your own luxury home in Moshi."
        image="Luxury modern villa exterior with private swimming pool and tropical garden, warm evening lighting, architectural photography"
    />

    {{-- Story --}}
    <section class="container-x py-20">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="fade-up">
                <span class="eyebrow">Welcome home</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">Everything under one roof</h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    Kili Luxe Villa was built for guests who want more than a room — they want a home. The open living and dining area flows toward the pool terrace, creating a bright, sociable space where your group can cook, dine and relax together.
                </p>
                <p class="mt-4 text-base leading-relaxed text-ink/70">
                    With three comfortable bedrooms and full air conditioning throughout, the villa suits families, couples travelling together and friends seeking privacy and calm. Outside, the private swimming pool and tropical garden are yours to enjoy from sunrise to late evening.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('rooms') }}" class="btn btn-green">View the bedrooms</a>
                    <a href="{{ route('gallery') }}" class="btn btn-ink-outline">Browse the gallery</a>
                </div>
            </div>

            <div class="fade-up grid grid-cols-2 gap-4">
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Bright modern living room of a luxury villa with a comfortable sofa and large windows opening to a pool" size="square" alt="Living room" class="h-48 w-full object-cover sm:h-60" />
                </div>
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Tropical garden and terrace of a luxury villa with outdoor seating and palm plants" size="square" alt="Garden terrace" class="h-48 w-full object-cover sm:h-60" />
                </div>
                <div class="col-span-2 overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Private villa swimming pool surrounded by sun loungers and lush plants, crystal clear water, sunny day" size="landscape_16_9" alt="Private pool" class="h-56 w-full object-cover sm:h-64" />
                </div>
            </div>
        </div>
    </section>

    {{-- Highlights --}}
    <section class="bg-sand py-20">
        <div class="container-x">
            <x-section-head eyebrow="At a glance" title="Signature features"
                text="The details that make a stay at Kili Luxe Villa effortless and memorable." />
            <div class="mt-12 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($discover as $item)
                    <div class="card fade-up p-6">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand/10 text-brand">
                            <x-villa-icon :name="$item['icon']" class="h-6 w-6" />
                        </span>
                        <h3 class="mt-5 font-display text-lg font-bold text-ink">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/65">{{ $item['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Amenities --}}
    <section id="amenities" class="container-x py-20">
        <x-section-head eyebrow="Included with your stay" title="Villa amenities"
            text="A full list of what you will find waiting for you at the villa." />
        <div class="mt-12 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($amenities as $amenity)
                <div class="flex items-center gap-3 rounded-2xl border border-black/5 bg-white px-4 py-3.5 shadow-soft">
                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-brand/10 text-brand">
                        <x-villa-icon name="check" class="h-4 w-4" />
                    </span>
                    <span class="text-sm font-medium text-ink/80">{{ $amenity }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Rooms preview --}}
    <section class="bg-brand-deep py-20 text-white">
        <div class="container-x">
            <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end">
                <x-section-head eyebrow="Sleep in comfort" title="Three beautiful bedrooms" light :center="false" />
                <a href="{{ route('rooms') }}" class="btn btn-gold shrink-0">Explore the rooms</a>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                @foreach ($rooms as $room)
                    <article class="card overflow-hidden bg-white/5 ring-1 ring-white/10">
                        <div class="h-52 overflow-hidden">
                            <x-villa-img :prompt="$room['prompt']" size="landscape_4_3" :alt="$room['name']" class="h-full w-full object-cover" />
                        </div>
                        <div class="p-6">
                            <h3 class="font-display text-lg font-bold text-white">{{ $room['name'] }}</h3>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wide text-gold">{{ $room['guests'] }} · {{ $room['bed'] }}</p>
                            <p class="mt-3 text-sm leading-relaxed text-white/70">{{ $room['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Why --}}
    <section class="container-x py-20">
        <x-section-head eyebrow="Why choose Kili Luxe Villa" title="Booked and hosted with care" />
        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($why as $item)
                <div class="fade-up rounded-2xl border border-black/5 bg-white p-6 shadow-soft">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-brand text-white">
                        <x-villa-icon name="check" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-4 font-display text-base font-bold text-ink">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink/65">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <x-cta-band title="Make Kili Luxe Villa your next escape" />
@endsection
