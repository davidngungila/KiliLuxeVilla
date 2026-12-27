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
    ],

];
