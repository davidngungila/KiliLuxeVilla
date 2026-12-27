@props(['seo' => []])

@php
    $title = $seo['title'] ?? config('site.brand.name');
    $description = $seo['description'] ?? config('site.brand.description');
    $canonical = $seo['canonical'] ?? url('/');
    $robots = $seo['robots'] ?? config('seo.default_robots', 'index,follow');
    $keywords = $seo['keywords'] ?? [];
    $ogTitle = $seo['og_title'] ?? $title;
    $ogDescription = $seo['og_description'] ?? $description;
    $ogImage = $seo['og_image'] ?? null;
    $ogType = $seo['og_type'] ?? 'website';
    $ogLocale = $seo['og_locale'] ?? config('seo.og_locale', 'en_US');
    $ogImageWidth = $seo['og_image_width'] ?? config('seo.og_image.width', 1200);
    $ogImageHeight = $seo['og_image_height'] ?? config('seo.og_image.height', 630);
    $imageAlt = $seo['image_alt'] ?? $ogTitle;
    $twitterCard = $seo['twitter_card'] ?? 'summary_large_image';
    $twitterSite = $seo['twitter_site'] ?? config('seo.twitter_site');
    $twitterTitle = $seo['twitter_title'] ?? $ogTitle;
    $twitterDescription = $seo['twitter_description'] ?? $ogDescription;
    $twitterImage = $seo['twitter_image'] ?? $ogImage;
    $schemaJson = $seo['schema_json'] ?? null;
    $headerScripts = $seo['header_scripts'] ?? null;
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
@if (filled($keywords))
    <meta name="keywords" content="{{ implode(', ', $keywords) }}">
@endif
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots }}">

<meta property="og:type" content="{{ $ogType }}">
<meta property="og:site_name" content="{{ config('site.brand.name') }}">
<meta property="og:locale" content="{{ $ogLocale }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:width" content="{{ $ogImageWidth }}">
    <meta property="og:image:height" content="{{ $ogImageHeight }}">
    @if (filled($imageAlt))
        <meta property="og:image:alt" content="{{ $imageAlt }}">
    @endif
@endif

<meta name="twitter:card" content="{{ $twitterCard }}">
@if (filled($twitterSite))
    <meta name="twitter:site" content="{{ $twitterSite }}">
@endif
<meta name="twitter:title" content="{{ $twitterTitle }}">
<meta name="twitter:description" content="{{ $twitterDescription }}">
@if ($twitterImage)
    <meta name="twitter:image" content="{{ $twitterImage }}">
    @if (filled($imageAlt))
        <meta name="twitter:image:alt" content="{{ $imageAlt }}">
    @endif
@endif

@if ($schemaJson)
    <script type="application/ld+json">{!! $schemaJson !!}</script>
@endif

{{-- Custom header scripts — editable by administrators only. --}}
@if (filled($headerScripts))
{!! $headerScripts !!}
@endif
