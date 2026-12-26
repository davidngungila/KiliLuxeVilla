<div class="pointer-events-none fixed inset-x-0 top-20 z-[95] flex flex-col items-center gap-3 px-4 sm:top-24" aria-live="polite">
    <template x-for="t in $store.toasts.items" :key="t.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-3"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-2xl border px-4 py-3 shadow-card backdrop-blur"
            :class="{
                'border-brand/20 bg-white/95': t.type === 'success',
                'border-red-200 bg-white/95': t.type === 'error',
                'border-amber-200 bg-white/95': t.type === 'warning',
            }"
        >
            <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full text-white"
                  :class="{
                      'bg-brand': t.type === 'success',
                      'bg-red-500': t.type === 'error',
                      'bg-amber-500': t.type === 'warning',
                  }">
                <svg x-show="t.type === 'success'" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <svg x-show="t.type !== 'success'" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><path d="M12 8v5M12 16h.01" stroke-linecap="round"/></svg>
            </span>
            <p class="flex-1 text-sm font-medium text-ink" x-text="t.message"></p>
            <button type="button" class="text-ink/40 transition hover:text-ink" @click="$store.toasts.dismiss(t.id)" aria-label="Dismiss">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg>
            </button>
        </div>
    </template>
</div>
