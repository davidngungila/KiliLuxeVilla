{{-- Full-screen submit progress: shown while any admin form is posting --}}
<div x-show="$store.submitState.active" x-cloak class="load-overlay" aria-live="polite">
    <div class="load-box">
        <div class="load-ring">
            <svg viewBox="0 0 120 120" aria-hidden="true">
                <circle class="load-track" cx="60" cy="60" r="54" />
                <circle class="load-value" cx="60" cy="60" r="54" />
            </svg>
        </div>
        <p class="load-wait">Please wait ....</p>
    </div>
</div>

{{-- Green tick splash shown once after a successful save --}}
@if (session('success'))
    <div x-data="{ show: true }" x-show="show" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-init="document.documentElement.style.overflow = 'hidden';
                 setTimeout(() => { show = false; document.documentElement.style.overflow = ''; }, 1800)"
         class="load-overlay">
        <div class="load-box">
            <span class="load-tick"><x-admin.icon name="check" /></span>
            <p class="load-done">Saved</p>
            <p class="load-note">{{ session('success') }}</p>
        </div>
    </div>
@endif
