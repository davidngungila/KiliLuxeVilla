<div x-data="successSplash({{ session('success') ? 'true' : 'false' }})" x-show="show" x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     class="fixed inset-0 z-[100] grid place-items-center bg-brand-deep/92 px-6 backdrop-blur-sm">
    <div class="flex flex-col items-center gap-4 text-center">
        <span class="grid h-24 w-24 place-items-center rounded-full bg-brand shadow-card">
            <svg class="h-12 w-12 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </span>
        <p class="font-display text-xl font-bold text-white">Request sent</p>
        <p class="max-w-sm text-sm text-white/70">Thank you for choosing Kili Luxe Villa. We will confirm your stay shortly.</p>
    </div>
</div>
