@extends('layouts.app')

@section('title', 'Bedrooms — ' . config('site.brand.name'))
@section('meta_description', 'Explore the three luxury bedrooms at Kili Luxe Villa — a master suite, a garden double room and a family room, all fully air conditioned.')

@php
    $rooms = config('site.rooms');
@endphp

@section('content')
    <x-page-hero
        crumb="Bedrooms"
        eyebrow="Sleep in comfort"
        title="Three bedrooms, all fully air conditioned"
        subtitle="Choose from a master suite, a calm garden double room and a family room — every one designed for restful nights."
        image="Luxury villa bedroom with a king size bed, soft cream linens, air conditioning and bright natural light, boutique hotel photography"
    />

    <section class="container-x py-20">
        <div class="space-y-16 lg:space-y-24">
            @foreach ($rooms as $index => $room)
                <div class="grid items-center gap-10 lg:grid-cols-2 {{ $index % 2 === 1 ? 'lg:[&>*:first-child]:order-2' : '' }}">
                    <div class="fade-up overflow-hidden rounded-3xl shadow-card">
                        <x-villa-img :prompt="$room['prompt']" size="landscape_4_3" :alt="$room['name']" class="h-72 w-full object-cover sm:h-96" />
                    </div>

                    <div class="fade-up">
                        <span class="eyebrow">Bedroom {{ $index + 1 }}</span>
                        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">{{ $room['name'] }}</h2>

                        <div class="mt-5 flex flex-wrap gap-3">
                            <span class="chip"><x-villa-icon name="users" class="h-3.5 w-3.5" /> {{ $room['guests'] }}</span>
                            <span class="chip"><x-villa-icon name="bed" class="h-3.5 w-3.5" /> {{ $room['bed'] }}</span>
                            <span class="chip"><x-villa-icon name="snow" class="h-3.5 w-3.5" /> {{ $room['size'] }}</span>
                        </div>

                        <p class="mt-5 text-base leading-relaxed text-ink/70">{{ $room['text'] }}</p>

                        <ul class="mt-6 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                            @foreach ($room['features'] as $feature)
                                <li class="flex items-center gap-3 text-sm font-medium text-ink/80">
                                    <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-brand/10 text-brand">
                                        <x-villa-icon name="check" class="h-3.5 w-3.5" />
                                    </span>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>

                        <a href="{{ route('booking') }}" class="btn btn-green mt-8">Book this villa</a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Shared spaces note --}}
    <section class="bg-sand py-20">
        <div class="container-x grid items-center gap-12 lg:grid-cols-2">
            <div class="fade-up">
                <span class="eyebrow">Shared spaces</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">Kitchen, dining and living — yours to enjoy</h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    All three bedrooms share the villa’s heart: a fully equipped kitchen, a generous indoor dining area and a comfortable living space that opens to the pool terrace. It is self-catering freedom with hotel-level comfort.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('villa') }}" class="btn btn-green">See all amenities</a>
                    <a href="{{ route('gallery') }}" class="btn btn-ink-outline">View the gallery</a>
                </div>
            </div>

            <div class="fade-up grid grid-cols-2 gap-4">
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Modern fully equipped villa kitchen with island counter, warm wood and white finishes, bright daylight" size="square" alt="Kitchen" class="h-44 w-full object-cover sm:h-52" />
                </div>
                <div class="overflow-hidden rounded-3xl shadow-card">
                    <x-villa-img prompt="Elegant dining area in a luxury villa set for six guests with pendant lighting" size="square" alt="Dining area" class="h-44 w-full object-cover sm:h-52" />
                </div>
            </div>
        </div>
    </section>

    <x-cta-band title="Reserve all three bedrooms for your group" text="The whole villa is yours — up to six guests, private pool included." />
@endsection
