@php
    $seo = $seo ?? app(\App\Services\Seo\SeoManager::class)->resolve('home');
@endphp
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="theme-color" content="#0b8624">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <x-seo-meta :seo="$seo" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    class="bg-cream text-ink antialiased"
    x-data
    x-init="
        @if (session('success')) $store.toasts.push(@js(session('success')), 'success'); @endif
        @if (session('error')) $store.toasts.push(@js(session('error')), 'error'); @endif
        @if (session('warning')) $store.toasts.push(@js(session('warning')), 'warning'); @endif
        @if ($errors->any()) $store.toasts.push(@js($errors->first()), 'error'); @endif
    "
>
    @include('partials.announcement')
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.floating')
    @include('partials.toasts')
    @include('partials.submit-overlay')
    @include('partials.success-splash')

    @stack('scripts')
</body>
</html>
