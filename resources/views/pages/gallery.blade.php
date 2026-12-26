@extends('layouts.app')

@section('title', 'Gallery — ' . config('site.brand.name'))
@section('meta_description', 'Browse photos of Kili Luxe Villa — the private swimming pool, living areas, kitchen, dining, bedrooms and tropical garden.')

@php
    $gallery = config('site.gallery');
    $images = collect($gallery)->map(fn ($g) => 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=' . urlencode($g['prompt']) . '&image_size=' . $g['size'])->all();
@endphp

@section('content')
    <x-page-hero
        crumb="Gallery"
        eyebrow="Take a look inside"
        title="A gallery of your private villa"
        subtitle="From the sparkling private pool to the calm bedrooms and bright living spaces — see where your Moshi escape begins."
        image="Luxury villa with private swimming pool and tropical garden photographed from the terrace at golden hour"
    />

    <section class="container-x py-20" x-data="lightbox({{ Illuminate\Support\Js::from($images) }})">
        <x-section-head eyebrow="Photo tour" title="Moments at Kili Luxe Villa"
            text="Tap any photo to view it full screen." />

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-3">
            @foreach ($gallery as $index => $shot)
                <button type="button"
                        class="group relative overflow-hidden rounded-2xl shadow-card ring-1 ring-black/5 focus:outline-none focus:ring-2 focus:ring-brand {{ $index === 0 ? 'col-span-2 sm:col-span-2 sm:row-span-2' : '' }}"
                        @click="show({{ $index }})"
                        aria-label="View {{ $shot['caption'] }}">
                    <x-villa-img :prompt="$shot['prompt']" :size="$shot['size']" :alt="$shot['caption']"
                        class="{{ $index === 0 ? 'h-64 w-full object-cover sm:h-full' : 'h-44 w-full object-cover sm:h-56' }} transition duration-500 group-hover:scale-105" />
                    <span class="absolute inset-0 bg-gradient-to-t from-brand-deep/70 via-transparent to-transparent opacity-0 transition group-hover:opacity-100"></span>
                    <span class="absolute bottom-3 left-3 translate-y-2 text-sm font-bold text-white opacity-0 transition group-hover:translate-y-0 group-hover:opacity-100">{{ $shot['caption'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- Lightbox --}}
        <div x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             class="fixed inset-0 z-[110] flex items-center justify-center bg-brand-deep/95 p-4"
             @keydown.window.escape="close()" @keydown.window.arrow-right="next()" @keydown.window.arrow-left="prev()">
            <button type="button" class="absolute right-4 top-4 grid h-11 w-11 place-items-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-brand-deep" @click="close()" aria-label="Close">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg>
            </button>

            <button type="button" class="absolute left-3 grid h-11 w-11 place-items-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-brand-deep sm:left-8" @click="prev()" aria-label="Previous photo">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M15 6l-6 6 6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>

            <figure class="mx-auto max-w-4xl text-center">
                <img :src="images[index]" alt="" class="mx-auto max-h-[78vh] w-auto rounded-2xl shadow-card">
                <figcaption class="mt-4 text-sm font-semibold uppercase tracking-[0.16em] text-gold" x-text="{{ Illuminate\Support\Js::from(collect($gallery)->pluck('caption')) }}[index]"></figcaption>
            </figure>

            <button type="button" class="absolute right-3 grid h-11 w-11 place-items-center rounded-full border border-white/25 text-white transition hover:bg-white hover:text-brand-deep sm:right-8" @click="next()" aria-label="Next photo">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
        </div>
    </section>

    <x-cta-band title="Like what you see?" text="Check availability and reserve Kili Luxe Villa for your dates." />
@endsection
