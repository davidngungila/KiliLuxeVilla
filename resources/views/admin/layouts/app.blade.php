@php
    $brand = config('site.brand');
    $user = auth()->user();

    // Primary link shown above the grouped navigation — no section header.
    $primaryItem = config('nav.primary');

    // Grouped MIS navigation — defined once in config/nav.php so the sidebar
    // and the "in progress" pages share the same structure.
    $navGroups = config('nav.groups');

    $accessible = fn (array $item) => $user === null || $user->canAccess($item['module']);
    $groupHasAccess = fn (array $group) => collect($group['items'])->contains($accessible);
    $groupIsActive = fn (array $group) => collect($group['items'])->contains(fn ($i) => $accessible($i) && request()->routeIs($i['match']));

    // Section that contains the current page — kept open when the sidebar loads.
    $activeGroup = collect($navGroups)->first($groupIsActive);
    $activeGroupId = $activeGroup ? \Illuminate\Support\Str::slug($activeGroup['label']) : null;

    // Flat index of accessible pages for the topbar quick search.
    $searchIndex = collect([$primaryItem])
        ->merge(collect($navGroups)->flatMap(fn ($g) => $g['items']))
        ->filter($accessible)
        ->map(fn ($i) => [
            'label' => html_entity_decode($i['label']),
            'url' => route($i['route']),
        ])
        ->values();
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Admin') · {{ $brand['name'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
    {{-- Sidebar typography hierarchy: main menu labels outrank their dropdown values.
         Inline so it applies without a Vite rebuild (public/build is not deployed). --}}
    <style>
        .sidebar .sb-section-label { font-size: 15px; }
        .sidebar .sb-section-title svg { width: 20px; height: 20px; }
        .sidebar .sb-item { font-size: 13px; padding: 7px 12px; margin-bottom: 0; }
        .sidebar .sb-item svg { width: 17px; height: 17px; }
        .sidebar .sb-item-primary { font-size: 14.5px; }

        /* Keep buttons on a single line (never wrap the label). */
        .btn { white-space: nowrap; }

        /* Section dropdown on "in progress" pages. */
        .section-dd { position: relative; display: inline-block; margin-bottom: 18px; }
        .section-dd-btn { display: inline-flex; align-items: center; gap: 10px; white-space: nowrap; padding: 9px 16px; border-radius: 20px; background: var(--white); border: 1.5px solid var(--line); color: var(--coffee-800); font-size: 13px; font-weight: 600; cursor: pointer; }
        .section-dd-btn:hover { background: var(--sand-100); }
        .section-dd-menu { position: absolute; z-index: 60; top: calc(100% + 6px); left: 0; min-width: 240px; background: var(--white); border: 1.5px solid var(--line); border-radius: 12px; box-shadow: 0 14px 34px rgba(28, 20, 12, 0.14); padding: 6px; }
        .section-dd-item { display: block; padding: 9px 12px; border-radius: 9px; color: var(--coffee-800); font-size: 13px; font-weight: 500; text-decoration: none; white-space: nowrap; }
        .section-dd-item:hover { background: var(--sand-100); }
        .section-dd-item.active { background: var(--terracotta-600); color: #fff; font-weight: 600; }

        /* Status tabs — every reservation state on one page. Single row, scrolls. */
        .status-tabs { display: flex; align-items: center; gap: 8px; overflow-x: auto; white-space: nowrap; margin-bottom: 18px; padding-bottom: 4px; }
        .status-tabs > .btn { flex: 0 0 auto; }
        .status-tabs .tab-count { display: inline-block; margin-left: 7px; padding: 1px 8px; border-radius: 999px; background: rgba(28, 20, 12, 0.09); font-size: 11.5px; font-weight: 700; }
        .status-tabs .btn-green .tab-count,
        .status-tabs .btn-primary .tab-count { background: rgba(255, 255, 255, 0.28); }
    </style>
    @stack('head')
</head>
<body
    class="antialiased"
    data-app="admin"
    x-data
    x-init="
        @if (session('success')) $store.toasts.push(@js(session('success')), 'success'); @endif
        @if (session('error')) $store.toasts.push(@js(session('error')), 'error'); @endif
        @if (session('warning')) $store.toasts.push(@js(session('warning')), 'warning'); @endif
        @if ($errors->any()) $store.toasts.push(@js($errors->first()), 'error'); @endif
    "
>
    {{-- Mobile overlay --}}
    <div class="mobile-overlay" :class="$store.admin.mobileOpen && 'show'" @click="$store.admin.closeMobile()"></div>

    {{-- ============================= SIDEBAR ============================= --}}
    <aside class="sidebar" :class="{ 'collapsed': $store.admin.collapsed, 'mobile-open': $store.admin.mobileOpen }">
        <div class="sb-brand">
            <div class="sb-mark">KL</div>
            <div class="sb-brand-text">
                <strong>{{ $brand['short'] }}</strong>
                <span>Management System</span>
            </div>
        </div>

        <nav class="sb-nav" x-data="{ open: @js($activeGroupId) }">
            @if ($accessible($primaryItem))
                <a href="{{ route($primaryItem['route']) }}"
                   class="sb-item sb-item-primary {{ request()->routeIs($primaryItem['match']) ? 'active' : '' }}">
                    <x-admin.icon :name="$primaryItem['icon']" />
                    <span>{!! $primaryItem['label'] !!}</span>
                </a>
            @endif
            @foreach ($navGroups as $group)
                @continue (! $groupHasAccess($group))
                @php $groupId = \Illuminate\Support\Str::slug($group['label']); @endphp
                <div class="sb-group">
                    <button type="button" class="sb-section-label"
                            @click="open = (open === @js($groupId) ? null : @js($groupId))"
                            :aria-expanded="(open === @js($groupId)).toString()">
                        <span class="sb-section-title">
                            <x-admin.icon :name="$group['icon']" />
                            <span>{{ $group['label'] }}</span>
                        </span>
                        <svg class="sb-caret" :class="open === @js($groupId) && 'open'" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div class="sb-group-items" x-show="open === @js($groupId) || $store.admin.collapsed" x-collapse>
                        @foreach ($group['items'] as $item)
                            @continue (! $accessible($item))
                            @php $active = request()->routeIs($item['match']); @endphp
                            <a href="{{ route($item['route']) }}" class="sb-item {{ $active ? 'active' : '' }}">
                                <x-admin.icon :name="$item['icon']" />
                                <span>{!! $item['label'] !!}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <form method="POST" action="{{ route('admin.logout') }}" data-no-loader style="margin-top:10px;">
                @csrf
                <button type="submit" class="sb-item"
                        style="width:100%;background:none;border:0;cursor:pointer;font-family:inherit;text-align:left;">
                    <x-admin.icon name="logout" />
                    <span>Logout</span>
                </button>
            </form>
        </nav>

        <div class="sb-footer">
            <div class="sb-user">
                <div class="sb-avatar">{{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}</div>
                <div class="sb-user-text">
                    <strong>{{ $user->name ?? 'Admin' }}</strong>
                    <span>{{ $user->email ?? '' }}</span>
                </div>
            </div>
        </div>
    </aside>

    {{-- ============================= MAIN ============================= --}}
    <div class="main">
        <header class="topbar">
            <button class="tb-toggle" type="button" @click="$store.admin.toggle()" aria-label="Toggle sidebar">
                <x-admin.icon name="menu" />
            </button>

            <div class="tb-search" x-data="adminSearch(@js($searchIndex))" @click.outside="open = false" style="position:relative;">
                <x-admin.icon name="search" />
                <input
                    type="text"
                    placeholder="Search the management system…"
                    x-model="q"
                    @focus="open = true"
                    @input="open = true"
                >
                <div x-show="open && results.length" x-cloak class="tb-results">
                    <template x-for="r in results" :key="r.url">
                        <button type="button" @click="go(r.url)">
                            <x-admin.icon name="arrow-right" />
                            <span x-text="r.label"></span>
                        </button>
                    </template>
                </div>
            </div>

            <div class="tb-right">
                <div class="tb-live"><span>Site live</span></div>
                <a class="tb-iconbtn" href="{{ route('admin.enquiries.index') }}" aria-label="Enquiries" title="Enquiries">
                    <x-admin.icon name="chat" />
                    @if (($unreadEnquiries ?? 0) > 0)<span class="tb-dot"></span>@endif
                </a>
                <a class="tb-iconbtn" href="{{ route('home') }}" target="_blank" rel="noopener" aria-label="View public site" title="View public site">
                    <x-admin.icon name="external" />
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" data-no-loader>
                    @csrf
                    <button type="submit" class="tb-iconbtn" aria-label="Sign out" title="Sign out">
                        <x-admin.icon name="logout" />
                    </button>
                </form>
            </div>
        </header>

        <div class="view-wrap">
            <div class="view-head">
                <div>
                    <h2>@yield('heading', 'Dashboard')</h2>
                    <p class="sub">@yield('subheading', 'Villa operations control centre')</p>
                </div>
                @if (trim($__env->yieldContent('back')) !== '' || trim($__env->yieldContent('actions')) !== '')
                    <div class="view-actions">
                        @yield('back')
                        @yield('actions')
                    </div>
                @endif
            </div>

            @yield('content')
        </div>
    </div>

    {{-- ============================= MODALS ============================= --}}
    <div class="modal-backdrop" id="formModal" onclick="if (event.target === this) AdminUI.closeModal('formModal')">
        <div class="modal modal-wide">
            <div class="modal-head">
                <h3 id="formModalTitle">Form</h3>
                <button type="button" class="modal-close" onclick="AdminUI.closeModal('formModal')">&times;</button>
            </div>
            <div class="modal-body" id="formModalBody"></div>
        </div>
    </div>

    <div class="modal-backdrop" id="confirmModal" onclick="if (event.target === this) AdminUI.closeModal('confirmModal')">
        <div class="modal modal-narrow">
            <div class="modal-head">
                <h3>Delete item?</h3>
                <button type="button" class="modal-close" onclick="AdminUI.closeModal('confirmModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p id="confirmText" style="font-size:14px;color:var(--ink-soft);line-height:1.6;">This action cannot be undone.</p>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" onclick="AdminUI.closeModal('confirmModal')">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="AdminUI.submitConfirmed()">Delete</button>
            </div>
        </div>
    </div>

    @include('partials.toasts')
    @include('partials.admin-loading')

    @stack('scripts')
</body>
</html>
