@extends('layouts.app')

@section('title', 'Contact — ' . config('site.brand.name'))
@section('meta_description', 'Contact Kili Luxe Villa by phone, email or WhatsApp. We are at Ng’ambo – Lombeta Street, Moshi.')

@php
    $contact = config('site.contact');
@endphp

@section('content')
    <x-page-hero
        crumb="Contact"
        eyebrow="We would love to host you"
        title="Get in touch with Kili Luxe Villa"
        subtitle="Call, email or message us on WhatsApp — whichever is easiest for you."
        image="Warm and welcoming villa entrance with tropical plants and soft lighting at dusk"
    />

    <section class="container-x py-20">
        <div class="grid gap-12 lg:grid-cols-[1fr_1.1fr]">
            {{-- Contact details --}}
            <div class="fade-up">
                <span class="eyebrow">Contact details</span>
                <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-ink sm:text-4xl">Reach us directly</h2>
                <p class="mt-5 text-base leading-relaxed text-ink/70">
                    Booking directly with us is quick and friendly. Send a message and we will reply with availability, rates and everything you need for a great stay.
                </p>

                <div class="mt-8 space-y-4">
                    <a href="{{ tel_url() }}" class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand text-white"><x-villa-icon name="phone" class="h-5 w-5" /></span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/45">Call us</p>
                            <p class="font-display text-base font-bold text-ink">{{ $contact['phone'] }}</p>
                        </div>
                    </a>

                    <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-[#25d366] text-white">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/45">WhatsApp</p>
                            <p class="font-display text-base font-bold text-ink">Message us now</p>
                        </div>
                    </a>

                    <a href="mailto:{{ $contact['email'] }}" class="card flex items-center gap-4 p-5 transition hover:-translate-y-0.5">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-gold text-brand-deep">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 5h18v14H3zm2 2v.4l7 4.6 7-4.6V7zm0 3.1V17h14V10l-7 4.5z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/45">Email</p>
                            <p class="font-display text-base font-bold text-ink">{{ $contact['email'] }}</p>
                        </div>
                    </a>

                    <div class="card flex items-center gap-4 p-5">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand/10 text-brand"><x-villa-icon name="pin" class="h-5 w-5" /></span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.14em] text-ink/45">Visit us</p>
                            <p class="font-display text-base font-bold text-ink">{{ $contact['address'] }}</p>
                            <p class="text-sm text-ink/60">{{ $contact['city'] }}, {{ $contact['country'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact form --}}
            <div class="fade-up card p-6 sm:p-8" x-data="submitForm" x-ref="form">
                <span class="eyebrow">Send a message</span>
                <h2 class="mt-3 font-display text-2xl font-bold text-ink">We usually reply within 24 hours</h2>

                <form action="{{ route('contact.store') }}" method="POST" class="mt-6 space-y-4" @submit="submit($event)">
                    @csrf
                    <input type="hidden" name="type" value="contact">

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="c-name">Full name *</label>
                            <input id="c-name" type="text" name="name" required value="{{ old('name') }}" placeholder="Your name" class="input @error('name') is-invalid @enderror">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="c-phone">Phone / WhatsApp *</label>
                            <input id="c-phone" type="text" name="phone" required value="{{ old('phone') }}" placeholder="+255 …" class="input @error('phone') is-invalid @enderror">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="c-email">E-mail *</label>
                        <input id="c-email" type="email" name="email" required value="{{ old('email') }}" placeholder="you@example.com" class="input @error('email') is-invalid @enderror">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="c-message">Message *</label>
                        <textarea id="c-message" name="message" rows="5" required placeholder="Tell us about your dates and any questions…" class="input @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-green w-full">Send message</button>
                    <p class="text-center text-xs text-ink/50">By sending this message you agree that we may contact you about your enquiry.</p>
                </form>
            </div>
        </div>
    </section>

    <section class="container-x pb-20">
        <div class="overflow-hidden rounded-3xl shadow-card ring-1 ring-black/5">
            <iframe
                title="Map of Kili Luxe Villa"
                class="h-80 w-full"
                loading="lazy"
                src="https://www.openstreetmap.org/export/embed.html?bbox=37.30%2C-3.39%2C37.38%2C-3.28&layer=mapnik&marker={{ $contact['map_lat'] }}%2C{{ $contact['map_lng'] }}"
            ></iframe>
        </div>
    </section>
@endsection
