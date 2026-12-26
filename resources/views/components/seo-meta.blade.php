@props(['seo' => []])

@php
    $title = $seo['title'] ?? config('site.brand.name');
    $description = $seo['description'] ?? config('site.brand.description');
    $canonical = $seo['canonical'] ?? url('/');
    $robots = $seo['robots'] ?? config('seo.default_robots', 'index,follow');
    $ogTitle = $seo['og_title'] ?? $title;
    $ogDescription = $seo['og_description'] ?? $description;
    $ogImage = $seo['og_image'] ?? null;
    $twitterCard = $seo['twitter_card'] ?? 'summary_large_image';
    $twitterTitle = $seo['twitter_title'] ?? $ogTitle;
    $twitterDescription = $seo['twitter_description'] ?? $ogDescription;
    $twitterImage = $seo['twitter_image'] ?? $ogImage;
    $schemaJson = $seo['schema_json'] ?? null;
    $headerScripts = $seo['header_scripts'] ?? null;
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}">
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="{{ $robots }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('site.brand.name') }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $canonical }}">
@if ($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
@endif

<meta name="twitter:card" content="{{ $twitterCard }}">
<meta name="twitter:title" content="{{ $twitterTitle }}">
<meta name="twitter:description" content="{{ $twitterDescription }}">
@if ($twitterImage)
    <meta name="twitter:image" content="{{ $twitterImage }}">
@endif

@if ($schemaJson)
    <script type="application/ld+json">{!! $schemaJson !!}</script>
@endif

{{-- Custom header scripts — editable by administrators only. --}}
@if (filled($headerScripts))
{!! $headerScripts !!}
@endif
