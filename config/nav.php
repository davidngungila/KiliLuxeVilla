<?php

/*
|--------------------------------------------------------------------------
| Admin navigation
|--------------------------------------------------------------------------
| Single source of truth for the management sidebar. Each item carries the
| named route it links to, an icon key, a route pattern used to mark it
| active, and the RBAC module key checked via User::canAccess().
|
| config/nav.php is also read by PlaceholderController so the "in progress"
| pages can show their section's sibling links without duplicating the list.
*/

return [

    // Standalone link shown above the grouped navigation — no section header.
    'primary' => [
        'label' => 'Dashboard',
        'route' => 'admin.dashboard',
        'icon' => 'home',
        'match' => 'admin.dashboard',
        'module' => 'dashboard',
    ],

    'groups' => [
        [
            'label' => 'Reservations',
            'icon' => 'calendar',
            // Every reservation state (pending, cancelled, checked-in,
            // checked-out…) is served by the one reservations page below, so
            // they are not repeated here as separate pages.
            'items' => [
                ['label' => 'All Reservations', 'route' => 'admin.reservations.index', 'icon' => 'list', 'match' => 'admin.reservations.index', 'module' => 'reservations'],
                ['label' => 'New Reservation', 'route' => 'admin.reservations.create', 'icon' => 'plus', 'match' => 'admin.reservations.create', 'module' => 'reservations'],
                ['label' => 'Reservation Calendar', 'route' => 'admin.calendar.index', 'icon' => 'calendar', 'match' => 'admin.calendar.index', 'module' => 'reservations'],
            ],
        ],
        [
            'label' => 'Guests',
            'icon' => 'users',
            // Directory / history / VIP are served by the one guests page below
            // through in-page tabs, so they are not separate pages.
            'items' => [
                [
                    'label' => 'Guests', 'route' => 'admin.guests.index', 'icon' => 'users', 'match' => 'admin.guests.index', 'module' => 'guests',
                    'tabs' => [
                        ['label' => 'All Guests', 'view' => 'all'],
                        ['label' => 'Directory', 'view' => 'directory'],
                        ['label' => 'History', 'view' => 'history'],
                        ['label' => 'VIP', 'view' => 'vip'],
                    ],
                ],
                ['label' => 'Guest Reviews', 'route' => 'admin.feedback.index', 'icon' => 'star', 'match' => 'admin.feedback.index', 'module' => 'feedback'],
                ['label' => 'Guest Communications', 'route' => 'admin.guests.communications', 'icon' => 'chat', 'match' => 'admin.guests.communications', 'module' => 'guests'],
            ],
        ],
        [
            'label' => 'Revenue',
            'icon' => 'dollar',
            // One reporting hub; every revenue/occupancy metric is a tab.
            'items' => [
                [
                    'label' => 'Revenue & Reports', 'route' => 'admin.revenue.overview', 'icon' => 'chart', 'match' => 'admin.revenue.overview', 'module' => 'reports',
                    'tabs' => [
                        ['label' => 'Overview', 'view' => 'overview'],
                        ['label' => 'Daily', 'route' => 'admin.payments.daily'],
                        ['label' => 'Monthly', 'view' => 'monthly'],
                        ['label' => 'By Booking', 'view' => 'by-booking'],
                        ['label' => 'Occupancy', 'view' => 'occupancy'],
                        ['label' => 'ADR', 'view' => 'adr'],
                        ['label' => 'RevPAR', 'view' => 'revpar'],
                        ['label' => 'Forecast', 'view' => 'forecast'],
                    ],
                ],
            ],
        ],
        [
            'label' => 'Operations',
            'icon' => 'wrench',
            'items' => [
                [
                    'label' => 'Rooms', 'route' => 'admin.rooms.index', 'icon' => 'bed', 'match' => 'admin.rooms.index', 'module' => 'housekeeping',
                    'tabs' => [
                        ['label' => 'Rooms & Villas', 'view' => 'rooms'],
                        ['label' => 'Room Status', 'view' => 'status'],
                    ],
                ],
                [
                    'label' => 'Housekeeping', 'route' => 'admin.housekeeping.index', 'icon' => 'broom', 'match' => 'admin.housekeeping.index', 'module' => 'housekeeping',
                    'tabs' => [
                        ['label' => 'Tasks', 'view' => 'tasks'],
                        ['label' => 'Cleaning Schedule', 'view' => 'schedule'],
                    ],
                ],
                [
                    'label' => 'Maintenance', 'route' => 'admin.maintenance.index', 'icon' => 'wrench', 'match' => 'admin.maintenance.index', 'module' => 'maintenance',
                    'tabs' => [
                        ['label' => 'Requests', 'view' => 'requests'],
                        ['label' => 'Schedule', 'view' => 'schedule'],
                    ],
                ],
                ['label' => 'Inventory & Supplies', 'route' => 'admin.inventory.index', 'icon' => 'box', 'match' => 'admin.inventory.index', 'module' => 'inventory'],
                ['label' => 'Incident Reports', 'route' => 'admin.incidents.index', 'icon' => 'warning', 'match' => 'admin.incidents.index', 'module' => 'maintenance'],
            ],
        ],
        [
            'label' => 'Finance',
            'icon' => 'coins',
            // Receipts and refunds are tabs on the payments page.
            'items' => [
                [
                    'label' => 'Payments', 'route' => 'admin.payments.index', 'icon' => 'card', 'match' => 'admin.payments.index', 'module' => 'payments',
                    'tabs' => [
                        ['label' => 'Payments', 'view' => 'payments'],
                        ['label' => 'Receipts', 'view' => 'receipts'],
                        ['label' => 'Refunds', 'view' => 'refunds'],
                    ],
                ],
                ['label' => 'Expenses', 'route' => 'admin.expenses.index', 'icon' => 'coins', 'match' => 'admin.expenses.index', 'module' => 'expenses'],
                ['label' => 'Invoices', 'route' => 'admin.invoices.index', 'icon' => 'receipt', 'match' => 'admin.invoices.index', 'module' => 'invoices'],
                ['label' => 'Accounts', 'route' => 'admin.accounts.index', 'icon' => 'wallet', 'match' => 'admin.accounts.index', 'module' => 'expenses'],
                ['label' => 'Financial Reports', 'route' => 'admin.reports.index', 'icon' => 'chart', 'match' => 'admin.reports.index', 'module' => 'reports'],
            ],
        ],
        [
            'label' => 'Team',
            'icon' => 'user',
            // Departments and staff activity are tabs on the staff / attendance pages.
            'items' => [
                [
                    'label' => 'Staff', 'route' => 'admin.staff.index', 'icon' => 'users', 'match' => 'admin.staff.index', 'module' => 'staff',
                    'tabs' => [
                        ['label' => 'Staff Directory', 'view' => 'staff'],
                        ['label' => 'Departments', 'view' => 'departments'],
                    ],
                ],
                [
                    'label' => 'Attendance', 'route' => 'admin.attendance.index', 'icon' => 'clock', 'match' => 'admin.attendance.index', 'module' => 'staff',
                    'tabs' => [
                        ['label' => 'Attendance', 'view' => 'attendance'],
                        ['label' => 'Staff Activity', 'view' => 'activity'],
                    ],
                ],
                ['label' => 'Roles & Permissions', 'route' => 'admin.roles.index', 'icon' => 'shield', 'match' => 'admin.roles.index', 'module' => 'users'],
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
    ],

];
