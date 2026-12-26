@extends('layouts.app')

@section('title', 'Book the Villa — ' . config('site.brand.name'))
@section('meta_description', 'Request a booking for Kili Luxe Villa. Tell us your dates and we will confirm availability with no obligation and no booking fees.')

@php
    $contact = config('site.contact');
@endphp

@section('content')
    <x-page-hero
        crumb="Book"
        eyebrow="No obligation, no booking fees"
        title="Request your stay at Kili Luxe Villa"
        subtitle="Share your dates and details below and we will send you availability, rates and a simple confirmation."
        image="Private villa swimming pool at sunset with sun loungers and warm lighting, luxury travel photography"
    />

    <section class="container-x py-20">
        <div class="grid gap-10 lg:grid-cols-[1.4fr_1fr]">
            {{-- Form --}}
            <div class="card p-6 sm:p-8" x-data="submitForm" x-ref="form">
                <form action="{{ route('booking.store') }}" method="POST" class="space-y-8" @submit="submit($event)">
                    @csrf
                    <input type="hidden" name="type" value="booking">

                    {{-- Stay information --}}
                    <fieldset>
                        <legend class="font-display text-lg font-bold text-ink">Stay information</legend>
                        <p class="mt-1 text-sm text-ink/60">When would you like to arrive and depart?</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-checkin">Check-in *</label>
                                <input id="b-checkin" type="date" name="check_in" required min="{{ date('Y-m-d') }}" value="{{ old('check_in', request('check_in')) }}" class="input @error('check_in') is-invalid @enderror">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-checkout">Check-out *</label>
                                <input id="b-checkout" type="date" name="check_out" required min="{{ date('Y-m-d', strtotime('+1 day')) }}" value="{{ old('check_out', request('check_out')) }}" class="input @error('check_out') is-invalid @enderror">
                            </div>
                        </div>
                    </fieldset>

                    {{-- Travellers --}}
                    <fieldset class="border-t border-black/5 pt-8">
                        <legend class="font-display text-lg font-bold text-ink">Travellers</legend>
                        <p class="mt-1 text-sm text-ink/60">The villa sleeps up to 6 guests across 3 bedrooms.</p>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-adults">Adults *</label>
                                <select id="b-adults" name="adults" class="input" required>
                                    @for ($i = 1; $i <= 6; $i++)
                                        <option value="{{ $i }}" @selected((int) old('adults', request('adults', 2)) === $i)>{{ $i }} {{ $i === 1 ? 'adult' : 'adults' }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-children">Children</label>
                                <select id="b-children" name="children" class="input">
                                    @for ($i = 0; $i <= 4; $i++)
                                        <option value="{{ $i }}" @selected((int) old('children', request('children', 0)) === $i)>{{ $i }} {{ $i === 1 ? 'child' : 'children' }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div class="mt-4">
                            <span class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50">Who is travelling? *</span>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach (['Family', 'Couple', 'Friends', 'Business', 'Solo'] as $type)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="guest_type" value="{{ $type }}" class="peer sr-only" @checked(old('guest_type') === $type) required>
                                        <span class="inline-flex rounded-full border border-black/10 px-4 py-2 text-sm font-semibold text-ink/70 transition peer-checked:border-brand peer-checked:bg-brand peer-checked:text-white">{{ $type }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </fieldset>

                    {{-- Preferences --}}
                    <fieldset class="border-t border-black/5 pt-8">
                        <legend class="font-display text-lg font-bold text-ink">Anything else you would like to share?</legend>
                        <textarea name="message" rows="5" placeholder="Tell us about your trip — airport pick-up, early check-in, a special occasion, or anything we should prepare for you…" class="input mt-4 @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                    </fieldset>

                    {{-- Contact details --}}
                    <fieldset class="border-t border-black/5 pt-8">
                        <legend class="font-display text-lg font-bold text-ink">Your contact details</legend>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-name">Full name *</label>
                                <input id="b-name" type="text" name="name" required value="{{ old('name') }}" placeholder="Your full name" class="input @error('name') is-invalid @enderror">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-email">E-mail *</label>
                                <input id="b-email" type="email" name="email" required value="{{ old('email') }}" placeholder="you@example.com" class="input @error('email') is-invalid @enderror">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-phone">Phone / WhatsApp *</label>
                                <input id="b-phone" type="text" name="phone" required value="{{ old('phone') }}" placeholder="+255 …" class="input @error('phone') is-invalid @enderror">
                            </div>
                            <div>
                                <label class="mb-1.5 block text-xs font-bold uppercase tracking-[0.14em] text-ink/50" for="b-country">Country</label>
                                <input id="b-country" type="text" name="country" value="{{ old('country') }}" placeholder="Your country" class="input">
                            </div>
                        </div>
                    </fieldset>

                    <div class="border-t border-black/5 pt-6">
                        <label class="flex items-start gap-3 text-sm text-ink/70">
                            <input type="checkbox" name="newsletter" value="1" class="mt-0.5 h-4 w-4 rounded border-black/20 text-brand focus:ring-brand">
                            <span>Send me occasional villa news and offers for future stays.</span>
                        </label>

                        <button type="submit" class="btn btn-gold mt-5 w-full sm:w-auto">Submit booking request</button>
                        <p class="mt-3 text-xs text-ink/50">By submitting this request you agree that our team may contact you about your booking.</p>
                    </div>
                </form>
            </div>

            {{-- Sidebar --}}
            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <div class="card bg-brand-deep p-7 text-white">
                    <h2 class="font-display text-xl font-bold">Why book directly with us</h2>
                    <ul class="mt-5 space-y-3.5 text-sm">
                        @foreach ([
                            'The whole villa, exclusively yours',
                            'Best rates — no booking fees',
                            'Private pool and full air conditioning',
                            'Reply within 24 hours',
                            'Fully equipped kitchen and dining',
                            'Flexible check-in on request',
                        ] as $point)
                            <li class="flex items-start gap-3">
                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-gold text-brand-deep">
                                    <x-villa-icon name="check" class="h-3 w-3" />
                                </span>
                                <span class="text-white/85">{{ $point }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 space-y-2.5 border-t border-white/10 pt-6">
                        <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full">Chat on WhatsApp</a>
                        <a href="{{ tel_url() }}" class="btn btn-outline w-full">Call {{ $contact['phone'] }}</a>
                    </div>
                </div>

                <div class="card p-7">
                    <h2 class="font-display text-lg font-bold text-ink">Guest rating</h2>
                    <div class="mt-3 flex items-center gap-3">
                        <span class="font-display text-4xl font-bold text-brand">5.0</span>
                        <div>
                            <div class="flex gap-0.5 text-gold">
                                @for ($i = 0; $i < 5; $i++)
                                    <x-villa-icon name="star" class="h-4 w-4" />
                                @endfor
                            </div>
                            <p class="mt-1 text-xs text-ink/55">Loved by our guests</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-ink/65">
                        “The private pool and full air conditioning made our stay so comfortable. Booking on WhatsApp was effortless.”
                    </p>
                    <a href="{{ route('location') }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-brand transition hover:gap-3">
                        See our location
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
