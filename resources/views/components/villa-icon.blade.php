@props(['name' => 'check', 'class' => 'h-5 w-5'])

@php
    $paths = [
        'pool' => '<path d="M2 17c1.6 0 1.6 1.2 3.4 1.2S7 17 8.7 17s1.6 1.2 3.4 1.2S13.7 17 15.4 17s1.6 1.2 3.4 1.2S20.4 17 22 17M2 21c1.6 0 1.6 1.2 3.4 1.2S7 21 8.7 21s1.6 1.2 3.4 1.2S13.7 21 15.4 21s1.6 1.2 3.4 1.2S20.4 21 22 21M7 14V6a2 2 0 114 0M7 10h8a2 2 0 110 4H9" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'bed' => '<path d="M3 7v11M3 12h18v6M21 18v-5a3 3 0 00-3-3H10v2M6 10h3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'kitchen' => '<path d="M6 3v8a2 2 0 104 0V3M8 11v10M16 3c-1.5 0-2.5 1.5-2.5 3.5S14.5 10 16 10v11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'snow' => '<path d="M12 2v20M4.5 6.5l15 11M19.5 6.5l-15 11M12 6l2-2-2-2-2 2zM12 20l-2 2 2 2 2-2z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'wifi' => '<path d="M5 12a10 10 0 0114 0M8 15a6 6 0 018 0M12 19h.01" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>',
        'car' => '<path d="M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11M5 11h14v5H5zM7 16v2M17 16v2M7.5 13.5h.01M16.5 13.5h.01" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'leaf' => '<path d="M20 4c0 8-5 13-13 13M4 20c0-6 4-10 10-11" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8zM19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'shield' => '<path d="M12 3l7 3v6c0 4-3 7-7 9-4-2-7-5-7-9V6zM9 12l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'check' => '<path d="M5 13l4 4L19 7" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>',
        'pin' => '<path d="M12 21s7-6 7-11a7 7 0 10-14 0c0 5 7 11 7 11z M12 10.5a2 2 0 100-.01" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'users' => '<path d="M16 20v-1.5a4 4 0 00-4-4H7a4 4 0 00-4 4V20M9.5 10.5a3.5 3.5 0 100-7 3.5 3.5 0 000 7zM21 20v-1.5a4 4 0 00-3-3.87M16.5 3.6a4 4 0 010 7.75" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'calendar' => '<path d="M7 3v3M17 3v3M4 8h16M5 6h14a1 1 0 011 1v12a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
        'phone' => '<path d="M6.6 10.8a15.1 15.1 0 006.6 6.6l2.2-2.2a1 1 0 011-.24 11.4 11.4 0 003.6.58 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11.4 11.4 0 00.58 3.6 1 1 0 01-.25 1z" fill="currentColor"/>',
        'star' => '<path d="M12 2l2.9 6.3 6.9.6-5.2 4.6 1.5 6.8L12 16.9 5.9 20.3l1.5-6.8L2.2 8.9l6.9-.6z" fill="currentColor"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" aria-hidden="true">
    {!! $paths[$name] ?? $paths['check'] !!}
</svg>
