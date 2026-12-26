@php
    $contact = config('site.contact');
@endphp

{{-- Floating WhatsApp button --}}
<a href="{{ wa_url() }}" target="_blank" rel="noopener"
   class="fixed bottom-24 right-4 z-40 grid h-14 w-14 place-items-center rounded-full bg-[#25d366] text-white shadow-card transition hover:scale-110 sm:bottom-6 sm:right-6"
   aria-label="Chat with us on WhatsApp">
    <span class="absolute inset-0 animate-ping rounded-full bg-[#25d366]/40"></span>
    <svg class="relative h-7 w-7" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
</a>

{{-- Mobile sticky action bar --}}
<div class="fixed inset-x-0 bottom-0 z-40 border-t border-black/5 bg-cream/95 backdrop-blur sm:hidden">
    <div class="grid grid-cols-3 divide-x divide-black/5">
        <a href="{{ tel_url() }}" class="flex flex-col items-center gap-1 py-2.5 text-[0.68rem] font-bold uppercase tracking-wide text-ink">
            <svg class="h-5 w-5 text-brand" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.24 11.4 11.4 0 003.6.58 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.4 11.4 0 00.58 3.6 1 1 0 01-.25 1z"/></svg>
            Call
        </a>
        <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="flex flex-col items-center gap-1 py-2.5 text-[0.68rem] font-bold uppercase tracking-wide text-ink">
            <svg class="h-5 w-5 text-[#25d366]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
            WhatsApp
        </a>
        <a href="{{ route('booking') }}" class="flex flex-col items-center gap-1 py-2.5 text-[0.68rem] font-bold uppercase tracking-wide text-ink">
            <svg class="h-5 w-5 text-gold-dark" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2v2H5a2 2 0 00-2 2v13a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2V2h-2v2H9V2zm12 7v10H5V9zM7 11h5v5H7z"/></svg>
            Book
        </a>
    </div>
</div>
<div class="h-16 sm:hidden" aria-hidden="true"></div>
