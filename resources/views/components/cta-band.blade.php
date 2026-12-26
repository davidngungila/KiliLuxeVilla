@props([
    'title' => 'Ready to make the villa yours?',
    'text' => 'Book the whole villa for your dates — private pool, full air conditioning and space for up to six guests.',
])

<section class="relative overflow-hidden bg-brand-deep">
    <div class="absolute inset-0 opacity-25">
        <x-villa-img prompt="Private luxury villa swimming pool glowing at night with warm string lights and loungers, tropical garden, cinematic" size="landscape_16_9" alt="" class="h-full w-full object-cover" />
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-brand-deep via-brand-deep/85 to-brand-deep/50"></div>

    <div class="container-x relative flex flex-col items-center gap-8 py-16 text-center lg:flex-row lg:justify-between lg:text-left">
        <div class="max-w-xl">
            <h2 class="font-display text-3xl font-bold text-white text-balance sm:text-4xl">{{ $title }}</h2>
            <p class="mt-4 text-base leading-relaxed text-white/75">{{ $text }}</p>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('booking') }}" class="btn btn-gold">Book the villa</a>
            <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
                WhatsApp us
            </a>
            <a href="{{ tel_url() }}" class="btn btn-outline">Call us</a>
        </div>
    </div>
</section>
