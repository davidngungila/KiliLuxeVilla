@props([
    'prompt' => '',
    'url' => null,
    'size' => 'landscape_4_3',
    'alt' => '',
    'eager' => false,
])

@php
    $src = $url ?: 'https://coresg-normal.trae.ai/api/ide/v1/text_to_image?prompt=' . urlencode($prompt) . '&image_size=' . $size;
    $altText = $alt !== '' ? $alt : (($seo['image_alt'] ?? '') ?: config('site.brand.name'));
@endphp

<img
    src="{{ $src }}"
    alt="{{ $altText }}"
    loading="{{ $eager ? 'eager' : 'lazy' }}"
    @if ($eager) fetchpriority="high" @endif
    {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}
>
