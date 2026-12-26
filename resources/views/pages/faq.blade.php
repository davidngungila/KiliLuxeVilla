@extends('layouts.app')

@section('title', 'FAQ — ' . config('site.brand.name'))
@section('meta_description', 'Answers to common questions about staying at Kili Luxe Villa — location, booking, amenities, check-in and more.')

@php
    $faqs = config('site.faqs');
@endphp

@section('content')
    <x-page-hero
        crumb="FAQ"
        eyebrow="Good to know"
        title="Frequently asked questions"
        subtitle="Everything you need to know before you book your stay at Kili Luxe Villa."
        image="Peaceful luxury villa garden with seating, tropical plants and soft afternoon light"
    />

    <section class="container-x py-20">
        <div class="mx-auto max-w-3xl" x-data="{ open: 0 }">
            <div class="space-y-3">
                @foreach ($faqs as $index => $faq)
                    <div class="card overflow-hidden">
                        <button type="button" class="flex w-full items-center justify-between gap-4 px-5 py-5 text-left"
                                @click="open = open === {{ $index }} ? null : {{ $index }}">
                            <span class="font-display text-base font-bold text-ink sm:text-lg">{{ $faq['q'] }}</span>
                            <svg class="h-4 w-4 shrink-0 text-gold-dark transition" :class="{ 'rotate-180': open === {{ $index }} }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="open === {{ $index }}" x-collapse>
                            <p class="px-5 pb-5 text-sm leading-relaxed text-ink/70">{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 card bg-brand-deep p-8 text-center text-white">
                <h2 class="font-display text-2xl font-bold">Still have a question?</h2>
                <p class="mx-auto mt-3 max-w-lg text-sm leading-relaxed text-white/75">
                    Message us on WhatsApp or give us a call — we are happy to help you plan your stay.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp">WhatsApp us</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline">Contact page</a>
                </div>
            </div>
        </div>
    </section>

    <x-cta-band />
@endsection
