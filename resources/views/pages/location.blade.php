@extends('layouts.app')

@section('title', 'Location — ' . config('site.brand.name'))
@section('meta_description', 'Kili Luxe Villa is located at Ng’ambo – Lombeta Street, Moshi. Find directions, map and travel tips.')

@php
    $contact = config('site.contact');
@endphp

@section('content')
    <x-page-hero
        crumb="Location"
        eyebrow="Find us easily"
        title="Ng’ambo – Lombeta Street, Moshi"
        subtitle="A calm residential street close to town — look for our roadside directional sign as you arrive."
        image="Aerial view of Moshi town Tanzania with green trees and Mount Kilimanjaro in the distance, sunny day"
    />

    <section class="container-x py-20">
        <div class="grid gap-12 lg:grid-cols-2">
            <div class="fade-up">
                <span class="eyebrow">Getting here</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">Simple to reach, easy to remember</h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    Kili Luxe Villa sits on Lombeta Street in Ng’ambo. Many guests find us through our roadside directional sign on arrival — and if you would prefer a hand, message us on WhatsApp and we will guide you straight to the gate.
                </p>

                <div class="mt-8 space-y-4">
                    @foreach ([
                        ['Step 1', 'Head toward Ng’ambo from Moshi town centre.'],
                        ['Step 2', 'Turn onto Lombeta Street and look for our roadside directional sign.'],
                        ['Step 3', 'Arrive, message us on WhatsApp and we will open the gate for you.'],
                    ] as $step)
                        <div class="flex gap-4 rounded-2xl border border-black/5 bg-white p-5 shadow-soft">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand font-display text-sm font-bold text-white">{{ $loop->iteration }}</span>
                            <div>
                                <p class="font-display text-sm font-bold uppercase tracking-wide text-gold-dark">{{ $step[0] }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-ink/70">{{ $step[1] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="fade-up space-y-6">
                <div class="overflow-hidden rounded-3xl shadow-card ring-1 ring-black/5">
                    <iframe
                        title="Map of Kili Luxe Villa"
                        class="h-72 w-full lg:h-80"
                        loading="lazy"
                        src="https://www.openstreetmap.org/export/embed.html?bbox=37.30%2C-3.39%2C37.38%2C-3.28&layer=mapnik&marker={{ $contact['map_lat'] }}%2C{{ $contact['map_lng'] }}"
                    ></iframe>
                </div>

                <div class="card p-6">
                    <h3 class="font-display text-lg font-bold text-ink">Contact the villa</h3>
                    <div class="mt-5 space-y-4 text-sm">
                        <div class="flex items-start gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><x-villa-icon name="pin" class="h-5 w-5" /></span>
                            <div>
                                <p class="font-bold text-ink">{{ $contact['address'] }}</p>
                                <p class="text-ink/60">{{ $contact['city'] }}, {{ $contact['country'] }}</p>
                            </div>
                        </div>
                        <a href="{{ tel_url() }}" class="flex items-start gap-3 transition hover:text-brand">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><x-villa-icon name="phone" class="h-4 w-4" /></span>
                            <div>
                                <p class="font-bold text-ink">{{ $contact['phone'] }}</p>
                                <p class="text-ink/60">Call us any time</p>
                            </div>
                        </a>
                        <a href="mailto:{{ $contact['email'] }}" class="flex items-start gap-3 transition hover:text-brand">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand/10 text-brand"><x-villa-icon name="users" class="h-5 w-5" /></span>
                            <div>
                                <p class="font-bold text-ink">{{ $contact['email'] }}</p>
                                <p class="text-ink/60">Email us</p>
                            </div>
                        </a>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ wa_url('Hello Kili Luxe Villa, please could you send me directions to the villa?') }}" target="_blank" rel="noopener" class="btn btn-whatsapp">Get directions on WhatsApp</a>
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $contact['map_lat'] }},{{ $contact['map_lng'] }}" target="_blank" rel="noopener" class="btn btn-ink-outline">Open in Google Maps</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Nearby --}}
    <section class="bg-sand py-20">
        <div class="container-x">
            <x-section-head eyebrow="Around the villa" title="What’s nearby" text="A convenient base for exploring Moshi and the Kilimanjaro region." />
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Moshi town centre', 'Shops, banks, cafés and restaurants a short drive away.', 'pin'],
                    ['Kilimanjaro views', 'On clear days the mountain crowns the skyline.', 'leaf'],
                    ['Coffee farms', 'Visit working coffee estates and learn the craft.', 'sparkle'],
                    ['Airport & safaris', 'Easy connections to Kilimanjaro Airport and safari parks.', 'car'],
                ] as $near)
                    <div class="card fade-up p-6">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand/10 text-brand"><x-villa-icon :name="$near[2]" class="h-6 w-6" /></span>
                        <h3 class="mt-5 font-display text-base font-bold text-ink">{{ $near[0] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink/65">{{ $near[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-cta-band title="Plan your route to Kili Luxe Villa" />
@endsection
