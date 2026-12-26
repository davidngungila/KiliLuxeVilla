@php
    $brand = config('site.brand');
    $nav = config('site.nav');
    $route = current_route();
@endphp

<div x-show="open" x-cloak class="fixed inset-0 z-[70] lg:hidden" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="absolute inset-0 bg-brand-deep/70 backdrop-blur-sm"
         x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="toggle()"></div>

    <aside class="absolute right-0 top-0 flex h-full w-[88%] max-w-sm flex-col bg-cream shadow-card"
           x-show="open"
           x-transition:enter="transition ease-out duration-300"
           x-transition:enter-start="translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-200"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="translate-x-full">
        <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
            <span class="font-display text-base font-bold text-ink">{{ $brand['name'] }}</span>
            <button type="button" class="grid h-10 w-10 place-items-center rounded-full border border-black/10 text-ink" @click="toggle()" aria-label="Close menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-3" aria-label="Mobile">
            @foreach ($nav as $item)
                @if (! empty($item['children']))
                    <div class="border-b border-black/5 last:border-0">
                        <button type="button"
                                class="flex w-full items-center justify-between px-3 py-3.5 text-left font-semibold text-ink"
                                @click="toggleGroup('{{ $item['label'] }}')">
                            {{ $item['label'] }}
                            <svg class="h-4 w-4 text-gold-dark transition" :class="{ 'rotate-180': group === '{{ $item['label'] }}' }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </button>
                        <div x-show="group === '{{ $item['label'] }}'" x-collapse class="pb-2">
                            @foreach ($item['children'] as $child)
                                <a href="{{ route($child['route']) }}{{ $child['hash'] ?? '' }}"
                                   class="block rounded-xl px-4 py-2.5 text-sm font-medium text-ink/80 transition hover:bg-sand hover:text-brand">
                                    {{ $child['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ route($item['route']) }}"
                       class="block border-b border-black/5 px-3 py-3.5 font-semibold text-ink transition last:border-0 {{ $route === $item['route'] ? 'text-brand' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        </nav>

        <div class="space-y-2.5 border-t border-black/5 px-5 py-4">
            <a href="{{ route('booking') }}" class="btn btn-gold w-full">Book Now</a>
            <div class="grid grid-cols-2 gap-2.5">
                <a href="{{ wa_url() }}" target="_blank" rel="noopener" class="btn btn-whatsapp w-full">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.5 14.4c-.3-.2-1.7-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.2-.3.2-.6.1a8.2 8.2 0 01-2.4-1.5 9 9 0 01-1.6-2c-.2-.3 0-.5.1-.6l.5-.6.3-.5a.6.6 0 000-.6l-1-2.3c-.2-.6-.5-.5-.7-.5h-.6a1.1 1.1 0 00-.8.4 3.3 3.3 0 00-1 2.4 5.8 5.8 0 001.2 3 12.9 12.9 0 005 4.4c.7.3 1.2.4 1.7.5a3 3 0 001.9-.3 2.6 2.6 0 001.3-1.5 1.6 1.6 0 00.1-1.5zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2zm0 18.2a8.2 8.2 0 01-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1112 20.2z"/></svg>
                    WhatsApp
                </a>
                <a href="{{ tel_url() }}" class="btn btn-ink-outline w-full">Call us</a>
            </div>
        </div>
    </aside>
</div>
