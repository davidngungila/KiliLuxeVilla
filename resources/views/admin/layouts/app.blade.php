@php
    $brand = config('site.brand');
    $user = auth()->user();

    // Primary link shown above the grouped navigation — no section header.
    $primaryItem = ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'home', 'match' => 'admin.dashboard', 'module' => 'dashboard'];

    // Grouped MIS navigation. Each item carries a module key used for RBAC gating.
    $navGroups = [
        [
            'label' => 'Reservations',
            'icon' => 'calendar',
            'items' => [
                ['label' => 'All Reservations', 'route' => 'admin.reservations.index', 'icon' => 'list', 'match' => 'admin.reservations.index', 'module' => 'reservations'],
                ['label' => 'New Reservation', 'route' => 'admin.reservations.create', 'icon' => 'plus', 'match' => 'admin.reservations.create', 'module' => 'reservations'],
                ['label' => 'Reservation Calendar', 'route' => 'admin.calendar.index', 'icon' => 'calendar', 'match' => 'admin.calendar.index', 'module' => 'reservations'],
                ['label' => 'Check-in', 'route' => 'admin.stays.index', 'icon' => 'key', 'match' => 'admin.stays.index', 'module' => 'stays'],
                ['label' => 'Check-out', 'route' => 'admin.checkouts.index', 'icon' => 'door', 'match' => 'admin.checkouts.index', 'module' => 'stays'],
                ['label' => 'Pending Reservations', 'route' => 'admin.reservations.pending', 'icon' => 'clock', 'match' => 'admin.reservations.pending', 'module' => 'reservations'],
                ['label' => 'Cancelled Reservations', 'route' => 'admin.reservations.cancelled', 'icon' => 'x', 'match' => 'admin.reservations.cancelled', 'module' => 'reservations'],
                ['label' => 'Availability Calendar', 'route' => 'admin.calendar.availability', 'icon' => 'calendar', 'match' => 'admin.calendar.availability', 'module' => 'calendar'],
            ],
        ],
        [
            'label' => 'Guests',
            'icon' => 'users',
            'items' => [
                ['label' => 'All Guests', 'route' => 'admin.guests.index', 'icon' => 'users', 'match' => 'admin.guests.index', 'module' => 'guests'],
                ['label' => 'Guest Directory', 'route' => 'admin.guests.directory', 'icon' => 'list', 'match' => 'admin.guests.directory', 'module' => 'guests'],
                ['label' => 'Guest History', 'route' => 'admin.guests.history', 'icon' => 'clock', 'match' => 'admin.guests.history', 'module' => 'guests'],
                ['label' => 'VIP Guests', 'route' => 'admin.guests.vip', 'icon' => 'star', 'match' => 'admin.guests.vip', 'module' => 'guests'],
                ['label' => 'Guest Reviews', 'route' => 'admin.feedback.index', 'icon' => 'star', 'match' => 'admin.feedback.index', 'module' => 'feedback'],
                ['label' => 'Guest Communications', 'route' => 'admin.guests.communications', 'icon' => 'chat', 'match' => 'admin.guests.communications', 'module' => 'guests'],
            ],
        ],
        [
            'label' => 'Revenue',
            'icon' => 'dollar',
            'items' => [
                ['label' => 'Revenue Overview', 'route' => 'admin.revenue.overview', 'icon' => 'chart', 'match' => 'admin.revenue.overview', 'module' => 'reports'],
                ['label' => 'Daily Revenue', 'route' => 'admin.payments.daily', 'icon' => 'chart', 'match' => 'admin.payments.daily', 'module' => 'payments'],
                ['label' => 'Monthly Revenue', 'route' => 'admin.revenue.monthly', 'icon' => 'chart', 'match' => 'admin.revenue.monthly', 'module' => 'reports'],
                ['label' => 'Revenue by Booking', 'route' => 'admin.revenue.by-booking', 'icon' => 'chart', 'match' => 'admin.revenue.by-booking', 'module' => 'reports'],
                ['label' => 'Occupancy Rate', 'route' => 'admin.revenue.occupancy', 'icon' => 'percent', 'match' => 'admin.revenue.occupancy', 'module' => 'reports'],
                ['label' => 'Average Daily Rate (ADR)', 'route' => 'admin.revenue.adr', 'icon' => 'dollar', 'match' => 'admin.revenue.adr', 'module' => 'reports'],
                ['label' => 'RevPAR', 'route' => 'admin.revenue.revpar', 'icon' => 'percent', 'match' => 'admin.revenue.revpar', 'module' => 'reports'],
                ['label' => 'Revenue Forecast', 'route' => 'admin.revenue.forecast', 'icon' => 'chart', 'match' => 'admin.revenue.forecast', 'module' => 'reports'],
            ],
        ],
        [
            'label' => 'Operations',
            'icon' => 'wrench',
            'items' => [
                ['label' => 'Room & Villa Management', 'route' => 'admin.rooms.index', 'icon' => 'bed', 'match' => 'admin.rooms.index', 'module' => 'housekeeping'],
                ['label' => 'Room Status', 'route' => 'admin.rooms.status', 'icon' => 'door', 'match' => 'admin.rooms.status', 'module' => 'housekeeping'],
                ['label' => 'Housekeeping', 'route' => 'admin.housekeeping.index', 'icon' => 'broom', 'match' => 'admin.housekeeping.index', 'module' => 'housekeeping'],
                ['label' => 'Cleaning Schedule', 'route' => 'admin.housekeeping.schedule', 'icon' => 'calendar', 'match' => 'admin.housekeeping.schedule', 'module' => 'housekeeping'],
                ['label' => 'Maintenance Requests', 'route' => 'admin.maintenance.index', 'icon' => 'wrench', 'match' => 'admin.maintenance.index', 'module' => 'maintenance'],
                ['label' => 'Maintenance Schedule', 'route' => 'admin.maintenance.schedule', 'icon' => 'calendar', 'match' => 'admin.maintenance.schedule', 'module' => 'maintenance'],
                ['label' => 'Inventory & Supplies', 'route' => 'admin.inventory.index', 'icon' => 'box', 'match' => 'admin.inventory.index', 'module' => 'inventory'],
                ['label' => 'Incident Reports', 'route' => 'admin.incidents.index', 'icon' => 'warning', 'match' => 'admin.incidents.index', 'module' => 'maintenance'],
            ],
        ],
        [
            'label' => 'Finance',
            'icon' => 'coins',
            'items' => [
                ['label' => 'Financial Overview', 'route' => 'admin.finance.overview', 'icon' => 'coins', 'match' => 'admin.finance.overview', 'module' => 'reports'],
                ['label' => 'Payments', 'route' => 'admin.payments.index', 'icon' => 'card', 'match' => 'admin.payments.index', 'module' => 'payments'],
                ['label' => 'Expenses', 'route' => 'admin.expenses.index', 'icon' => 'coins', 'match' => 'admin.expenses.index', 'module' => 'expenses'],
                ['label' => 'Invoices', 'route' => 'admin.invoices.index', 'icon' => 'receipt', 'match' => 'admin.invoices.index', 'module' => 'invoices'],
                ['label' => 'Receipts', 'route' => 'admin.receipts.index', 'icon' => 'receipt', 'match' => 'admin.receipts.index', 'module' => 'payments'],
                ['label' => 'Refunds', 'route' => 'admin.refunds.index', 'icon' => 'sync', 'match' => 'admin.refunds.index', 'module' => 'payments'],
                ['label' => 'Accounts', 'route' => 'admin.accounts.index', 'icon' => 'wallet', 'match' => 'admin.accounts.index', 'module' => 'expenses'],
                ['label' => 'Financial Reports', 'route' => 'admin.reports.index', 'icon' => 'chart', 'match' => 'admin.reports.index', 'module' => 'reports'],
            ],
        ],
        [
            'label' => 'Team',
            'icon' => 'user',
            'items' => [
                ['label' => 'Staff Directory', 'route' => 'admin.staff.index', 'icon' => 'users', 'match' => 'admin.staff.index', 'module' => 'staff'],
                ['label' => 'Departments', 'route' => 'admin.departments.index', 'icon' => 'layers', 'match' => 'admin.departments.index', 'module' => 'staff'],
                ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'icon' => 'shield', 'match' => 'admin.roles.index', 'module' => 'users'],
                ['label' => 'Attendance', 'route' => 'admin.attendance.index', 'icon' => 'clock', 'match' => 'admin.attendance.index', 'module' => 'staff'],
                ['label' => 'Staff Activity', 'route' => 'admin.staff.activity', 'icon' => 'clipboard', 'match' => 'admin.staff.activity', 'module' => 'staff'],
                ['label' => 'Task Assignments', 'route' => 'admin.tasks.index', 'icon' => 'check', 'match' => 'admin.tasks.index', 'module' => 'staff'],
            ],
        ],
        [
            'label' => 'System',
            'icon' => 'cog',
            'items' => [
                ['label' => 'Property Settings', 'route' => 'admin.settings.index', 'icon' => 'cog', 'match' => 'admin.settings.index', 'module' => 'settings'],
                ['label' => 'Website Management', 'route' => 'admin.website.index', 'icon' => 'globe', 'match' => 'admin.website.index', 'module' => 'settings'],
                ['label' => 'SEO Management', 'route' => 'admin.seo.index', 'icon' => 'search', 'match' => 'admin.seo.index', 'module' => 'seo'],
                ['label' => 'Notification Settings', 'route' => 'admin.notifications.index', 'icon' => 'bell', 'match' => 'admin.notifications.index', 'module' => 'settings'],
                ['label' => 'Email & SMS Settings', 'route' => 'admin.settings.communication', 'icon' => 'mail', 'match' => 'admin.settings.communication', 'module' => 'settings'],
                ['label' => 'Payment Gateway', 'route' => 'admin.settings.payment-gateway', 'icon' => 'card', 'match' => 'admin.settings.payment-gateway', 'module' => 'settings'],
                ['label' => 'Audit Logs', 'route' => 'admin.audit.index', 'icon' => 'clipboard', 'match' => 'admin.audit.index', 'module' => 'audit'],
                ['label' => 'Backup & Restore', 'route' => 'admin.backup.index', 'icon' => 'download', 'match' => 'admin.backup.index', 'module' => 'settings'],
                ['label' => 'System Configuration', 'route' => 'admin.system.index', 'icon' => 'cog', 'match' => 'admin.system.index', 'module' => 'settings'],
            ],
        ],
    ];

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
