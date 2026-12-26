<div class="toast-host" aria-live="polite">
    <template x-for="t in $store.toasts.items" :key="t.id">
        <div
            class="toast"
            :class="{ success: t.type === 'success', error: t.type === 'error', warning: t.type === 'warning' }"
            @click="$store.toasts.dismiss(t.id)"
        >
            <svg x-show="t.type === 'success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <svg x-show="t.type !== 'success'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v5M12 16h.01"/></svg>
            <span x-text="t.message"></span>
        </div>
    </template>
</div>
