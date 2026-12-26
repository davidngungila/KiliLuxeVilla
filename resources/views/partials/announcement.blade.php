@php
    $items = config('site.announcements');
    $contact = config('site.contact');
@endphp

<div class="relative z-[60] bg-brand-deep text-white">
    <div class="container-x flex items-center justify-between gap-4 py-2">
        <div class="marquee flex-1">
            <div class="marquee__track text-[0.72rem] font-semibold uppercase tracking-[0.18em] text-white/85">
                @foreach ($items as $item)
                    <span class="inline-flex items-center gap-3">
                        <svg class="h-3 w-3 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.3 6.9.6-5.2 4.6 1.5 6.8L12 16.9 5.9 20.3l1.5-6.8L2.2 8.9l6.9-.6z"/></svg>
                        {{ $item }}
                    </span>
                @endforeach
                @foreach ($items as $item)
                    <span class="inline-flex items-center gap-3" aria-hidden="true">
                        <svg class="h-3 w-3 text-gold" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.9 6.3 6.9.6-5.2 4.6 1.5 6.8L12 16.9 5.9 20.3l1.5-6.8L2.2 8.9l6.9-.6z"/></svg>
                        {{ $item }}
                    </span>
                @endforeach
            </div>
        </div>

        <a href="tel:{{ $contact['phone_link'] }}"
           class="hidden shrink-0 items-center gap-2 text-[0.72rem] font-bold uppercase tracking-[0.14em] text-white transition hover:text-gold md:inline-flex">
            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.24 11.4 11.4 0 003.6.58 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.4 11.4 0 00.58 3.6 1 1 0 01-.25 1z"/></svg>
            {{ $contact['phone'] }}
        </a>
    </div>
</div>
