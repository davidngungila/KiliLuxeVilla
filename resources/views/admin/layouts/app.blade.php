@php
    $brand = config('site.brand');
    $nav = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home', 'match' => 'admin.dashboard'],
        ['label' => 'SEO Settings', 'route' => 'admin.seo.index', 'icon' => 'search', 'match' => 'admin.seo.*'],
        ['label' => 'Keywords', 'route' => 'admin.keywords.index', 'icon' => 'tag', 'match' => 'admin.keywords.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') · {{ $brand['name'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body
    class="min-h-full bg-cream text-ink antialiased"
    x-data="{ sidebar: false }"
    x-init="
        @if (session('success')) $store.toasts.push(@js(session('success')), 'success'); @endif
        @if (session('error')) $store.toasts.push(@js(session('error')), 'error'); @endif
        @if (session('warning')) $store.toasts.push(@js(session('warning')), 'warning'); @endif
        @if ($errors->any()) $store.toasts.push(@js($errors->first()), 'error'); @endif
    "
>
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full overflow-y-auto bg-brand-deep text-white transition-transform duration-300 lg:static lg:translate-x-0"
            :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="flex items-center gap-3 px-6 py-6">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand font-display text-lg font-bold text-white">KL</span>
                <span class="leading-tight">
                    <span class="block font-display text-base font-bold">{{ $brand['short'] }}</span>
                    <span class="block text-[0.62rem] font-semibold uppercase tracking-[0.22em] text-gold">SEO &amp; Keywords</span>
                </span>
            </div>

            <nav class="mt-2 space-y-1 px-3">
                @foreach ($nav as $item)
                    @php $active = request()->routeIs($item['match']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-bold transition {{ $active ? 'bg-brand text-white shadow-soft' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        <x-admin.icon :name="$item['icon']" class="h-5 w-5" />
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto px-6 pb-6 pt-10">
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="flex items-center gap-2 text-xs font-semibold text-white/60 transition hover:text-gold">
                    <x-admin.icon name="external" class="h-4 w-4" />
                    View public site
                </a>
            </div>
        </aside>

        {{-- Backdrop (mobile) --}}
        <div x-show="sidebar" x-cloak @click="sidebar = false"
             x-transition.opacity class="fixed inset-0 z-30 bg-black/50 lg:hidden"></div>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-black/5 bg-white/90 px-4 py-3 backdrop-blur sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebar = true"
                            class="grid h-10 w-10 place-items-center rounded-lg border border-black/10 text-ink lg:hidden" aria-label="Open menu">
                        <x-admin.icon name="menu" class="h-5 w-5" />
                    </button>
                    <div>
                        <h1 class="font-display text-lg font-bold leading-tight">@yield('heading', 'Dashboard')</h1>
                        <p class="text-xs text-ink/50">@yield('subheading', 'Search visibility control centre')</p>
                    </div>
                </div>

                <div x-data="{ open: false }" class="relative">
                    <button type="button" @click="open = !open"
                            class="flex items-center gap-2 rounded-full border border-black/10 bg-white py-1.5 pl-1.5 pr-3 transition hover:border-brand/40">
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-brand text-xs font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="hidden text-sm font-bold sm:block">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <x-admin.icon name="chevron" class="h-4 w-4 text-ink/40" />
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         x-transition class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-black/5 bg-white shadow-card">
                        <div class="border-b border-black/5 px-4 py-3">
                            <p class="truncate text-sm font-bold">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="truncate text-xs text-ink/50">{{ auth()->user()->email ?? '' }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2 px-4 py-3 text-left text-sm font-semibold text-ink transition hover:bg-sand">
                                <x-admin.icon name="logout" class="h-4 w-4" />
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.toasts')

    @stack('scripts')
</body>
</html>
