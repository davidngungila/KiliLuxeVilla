<div x-show="$store.submitState.active" x-cloak
     class="fixed inset-0 z-[100] grid place-items-center bg-brand-deep/88 px-6 backdrop-blur-sm">
    <div class="flex flex-col items-center gap-5 text-center">
        <div class="relative h-32 w-32">
            <svg class="h-32 w-32 -rotate-90" viewBox="0 0 120 120" aria-hidden="true">
                <circle cx="60" cy="60" r="54" fill="none" stroke="rgba(255,255,255,0.15)" stroke-width="8"/>
                <circle cx="60" cy="60" r="54" fill="none" stroke="#c6a15b" stroke-width="8" stroke-linecap="round"
                        :stroke-dasharray="339.29"
                        :stroke-dashoffset="339.29 - (339.29 * $store.submitState.progress / 100)"/>
            </svg>
            <div class="absolute inset-0 grid place-items-center">
                <span class="font-display text-2xl font-bold text-white" x-text="$store.submitState.progress + '%'"></span>
            </div>
        </div>
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-gold" x-text="$store.submitState.label"></p>
        <p class="text-xs text-white/60">Please wait — this only takes a moment.</p>
    </div>
</div>
