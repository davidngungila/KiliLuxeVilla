@php
    $brand = config('site.brand');
    $contact = config('site.contact');
    $social = config('site.social');
    $year = date('Y');
@endphp

<footer class="bg-brand-deep text-white/80">
    <div class="container-x grid gap-10 py-16 lg:grid-cols-[1.4fr_1fr_1fr_1.4fr]">
        {{-- Brand --}}
        <div>
            <div class="flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full border-2 border-gold bg-white/5 font-display text-sm font-bold text-gold">KLV</span>
                <span class="font-display text-lg font-bold text-white">{{ $brand['name'] }}</span>
            </div>
            <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/70">{{ $brand['description'] }}</p>
            <div class="mt-6 flex items-center gap-3">
                @foreach (['instagram' => 'Instagram', 'facebook' => 'Facebook', 'tiktok' => 'TikTok'] as $key => $label)
                    <a href="{{ $social[$key] }}" target="_blank" rel="noopener" aria-label="{{ $label }}"
                       class="grid h-10 w-10 place-items-center rounded-full border border-white/15 text-white/70 transition hover:border-gold hover:bg-gold hover:text-brand-deep">
                        @if ($key === 'instagram')
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.2c3.2 0 3.6 0 4.9.1 1.2.1 1.8.3 2.2.4.6.2 1 .5 1.4.9.4.4.7.8.9 1.4.1.4.3 1 .4 2.2.1 1.3.1 1.7.1 4.9s0 3.6-.1 4.9c-.1 1.2-.3 1.8-.4 2.2-.2.6-.5 1-.9 1.4-.4.4-.8.7-1.4.9-.4.1-1 .3-2.2.4-1.3.1-1.7.1-4.9.1s-3.6 0-4.9-.1c-1.2-.1-1.8-.3-2.2-.4a3.7 3.7 0 01-1.4-.9 3.7 3.7 0 01-.9-1.4c-.1-.4-.3-1-.4-2.2C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.9c.1-1.2.3-1.8.4-2.2.2-.6.5-1 .9-1.4.4-.4.8-.7 1.4-.9.4-.1 1-.3 2.2-.4C8.4 2.2 8.8 2.2 12 2.2zm0 4.8A5 5 0 1017 12a5 5 0 00-5-5zm0 8.2A3.2 3.2 0 1115.2 12 3.2 3.2 0 0112 15.2zm5.2-8.4a1.2 1.2 0 11-1.2-1.2 1.2 1.2 0 011.2 1.2z"/></svg>
                        @elseif ($key === 'facebook')
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.5 21v-7h2.4l.4-2.9h-2.8V9.3c0-.8.2-1.4 1.4-1.4h1.5V5.3a20 20 0 00-2.2-.1c-2.2 0-3.7 1.3-3.7 3.8v2.1H8.2V14h2.1v7z"/></svg>
                        @else
                            <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 3c.4 1.9 1.6 3.4 3.5 3.9v2.4a6.5 6.5 0 01-3.5-1.1v5.9a5.6 5.6 0 11-5.6-5.6c.3 0 .6 0 .9.1v2.5a3.1 3.1 0 101.9 2.8V3z"/></svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Explore --}}
        <div>
            <h3 class="font-display text-sm font-bold uppercase tracking-[0.18em] text-gold">Explore</h3>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="{{ route('villa') }}" class="transition hover:text-gold">About the villa</a></li>
                <li><a href="{{ route('rooms') }}" class="transition hover:text-gold">Bedrooms</a></li>
                <li><a href="{{ route('gallery') }}" class="transition hover:text-gold">Gallery</a></li>
                <li><a href="{{ route('location') }}" class="transition hover:text-gold">Location</a></li>
                <li><a href="{{ route('faq') }}" class="transition hover:text-gold">FAQ</a></li>
            </ul>
        </div>

        {{-- Stay --}}
        <div>
            <h3 class="font-display text-sm font-bold uppercase tracking-[0.18em] text-gold">Stay</h3>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="{{ route('booking') }}" class="transition hover:text-gold">Book the villa</a></li>
                <li><a href="{{ route('booking') }}" class="transition hover:text-gold">Availability</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-gold">Contact us</a></li>
                <li><a href="{{ wa_url() }}" target="_blank" rel="noopener" class="transition hover:text-gold">WhatsApp</a></li>
            </ul>
        </div>

        {{-- Contact + newsletter --}}
        <div>
            <h3 class="font-display text-sm font-bold uppercase tracking-[0.18em] text-gold">Get in touch</h3>
            <ul class="mt-5 space-y-3 text-sm">
                <li class="flex items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a7 7 0 00-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 00-7-7zm0 9.5A2.5 2.5 0 1114.5 9 2.5 2.5 0 0112 11.5z"/></svg>
                    <span>{{ $contact['address'] }},<br>{{ $contact['city'] }}, {{ $contact['country'] }}</span>
                </li>
                <li>
                    <a href="{{ tel_url() }}" class="flex items-center gap-3 transition hover:text-gold">
                        <svg class="h-4 w-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.24 11.4 11.4 0 003.6.58 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.4 11.4 0 00.58 3.6 1 1 0 01-.25 1z"/></svg>
                        {{ $contact['phone'] }}
                    </a>
                </li>
                <li>
                    <a href="mailto:{{ $contact['email'] }}" class="flex items-center gap-3 transition hover:text-gold">
                        <svg class="h-4 w-4 shrink-0 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 5h18v14H3zm2 2v.4l7 4.6 7-4.6V7zm0 3.1V17h14V10l-7 4.5z"/></svg>
                        {{ $contact['email'] }}
                    </a>
                </li>
            </ul>

            <form x-data="submitForm" x-ref="form" @submit="submit($event)"
                  action="{{ route('newsletter.store') }}" method="POST" class="mt-6">
                @csrf
                <input type="hidden" name="type" value="newsletter">
                <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.16em] text-white/60" for="newsletter-email">Newsletter</label>
                <div class="flex gap-2">
                    <input id="newsletter-email" type="email" name="email" required placeholder="Your e-mail"
                           class="input flex-1 border-0 bg-white/95 text-ink placeholder:text-ink/40">
                    <button type="submit" class="btn btn-gold shrink-0 px-5">Sign up</button>
                </div>
            </form>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-x flex flex-col items-center justify-between gap-3 py-6 text-xs text-white/60 sm:flex-row">
            <p>&copy; {{ $year }} {{ $brand['name'] }}. All rights reserved.</p>
            <p>
                {{ $contact['address'] }} · {{ $contact['city'] }}
            </p>
            <p>
                Engineered and Developed by <span class="font-semibold text-white/80">David Ngungila</span>
            </p>
        </div>
    </div>
</footer>
