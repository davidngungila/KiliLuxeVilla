<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Staff roles (M11 / M15)
    |--------------------------------------------------------------------------
    */
    'roles' => [
        'owner' => 'Owner / Admin',
        'manager' => 'Manager',
        'receptionist' => 'Receptionist',
        'housekeeping' => 'Housekeeping',
        'maintenance' => 'Maintenance',
        'accountant' => 'Accountant',
    ],

    /*
    |--------------------------------------------------------------------------
    | Module access control
    |--------------------------------------------------------------------------
    | Each key is an MIS module identifier; the value lists the roles allowed to
    | reach it. The owner/admin role is always allowed regardless of this list.
    | A '*' grants access to everything.
    */
    'role_modules' => [
        'owner' => ['*'],
        'manager' => [
            'dashboard', 'reservations', 'calendar', 'guests', 'stays', 'feedback',
            'rates', 'invoices', 'payments', 'housekeeping', 'maintenance',
            'inventory', 'expenses', 'staff', 'reports', 'messages',
        ],
        'receptionist' => [
            'dashboard', 'reservations', 'calendar', 'guests', 'stays', 'invoices', 'payments', 'messages',
        ],
        'housekeeping' => ['dashboard', 'housekeeping', 'inventory'],
        'maintenance' => ['dashboard', 'maintenance', 'inventory'],
        'accountant' => ['dashboard', 'invoices', 'payments', 'expenses', 'reports'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Booking sources (M2)
    |--------------------------------------------------------------------------
    */
    'reservation_sources' => [
        'website' => 'Website',
        'phone' => 'Phone',
        'whatsapp' => 'WhatsApp',
        'walk_in' => 'Walk-in',
        'airbnb' => 'Airbnb',
        'booking_com' => 'Booking.com',
        'referral' => 'Referral',
        'other' => 'Other',
    ],

    /*
    |--------------------------------------------------------------------------
    | Reservation statuses (M2)
    |--------------------------------------------------------------------------
    */
    'reservation_statuses' => [
        'enquiry' => 'Enquiry',
        'pending' => 'Pending',
        'confirmed' => 'Confirmed',
        'checked_in' => 'Checked-in',
        'checked_out' => 'Checked-out',
        'cancelled' => 'Cancelled',
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment methods & types (M5)
    |--------------------------------------------------------------------------
    */
    'payment_methods' => [
        'mobile_money' => 'Mobile money',
        'cash' => 'Cash',
        'bank' => 'Bank transfer',
        'card' => 'Card',
        'other' => 'Other',
    ],

    'payment_types' => [
        'deposit' => 'Deposit',
        'balance' => 'Balance',
        'security_deposit' => 'Security deposit',
        'settlement' => 'Deposit settlement',
        'refund' => 'Refund',
        'adjustment' => 'Adjustment',
    ],

    /*
    |--------------------------------------------------------------------------
    | Housekeeping (M7)
    |--------------------------------------------------------------------------
    */
    'housekeeping_statuses' => [
        'dirty' => 'Dirty',
        'cleaning' => 'Cleaning',
        'inspected' => 'Inspected',
        'ready' => 'Ready',
        'done' => 'Done',
    ],

    'housekeeping_types' => [
        'cleaning' => 'Cleaning',
        'pool' => 'Pool',
        'garden' => 'Garden',
        'laundry' => 'Laundry & linen',
        'inspection' => 'Inspection',
    ],

    /*
    |--------------------------------------------------------------------------
    | Maintenance (M8)
    |--------------------------------------------------------------------------
    */
    'maintenance_categories' => [
        'air_conditioning' => 'Air conditioning',
        'pool_pump' => 'Pool pump',
        'water_tank' => 'Water tank',
        'generator' => 'Generator',
        'electrical' => 'Electrical',
        'plumbing' => 'Plumbing',
        'furniture' => 'Furniture',
        'other' => 'Other',
    ],

    'maintenance_priorities' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ],

    'maintenance_statuses' => [
        'open' => 'Open',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'deferred' => 'Deferred',
    ],

    /*
    |--------------------------------------------------------------------------
    | Inventory (M9)
    |--------------------------------------------------------------------------
    */
    'inventory_categories' => [
        'toiletry' => 'Toiletries',
        'cleaning' => 'Cleaning supplies',
        'pool_chemical' => 'Pool chemicals',
        'kitchen' => 'Kitchen items',
        'linen' => 'Linen & towels',
        'other' => 'Other',
    ],

    'asset_categories' => [
        'furniture' => 'Furniture',
        'appliance' => 'Appliance',
        'equipment' => 'Equipment',
        'electronics' => 'Electronics',
    ],

    'asset_conditions' => [
        'new' => 'New',
        'good' => 'Good',
        'fair' => 'Fair',
        'poor' => 'Poor',
        'damaged' => 'Damaged',
    ],

    /*
    |--------------------------------------------------------------------------
    | Expenses (M10)
    |--------------------------------------------------------------------------
    */
    'expense_categories' => [
        'electricity' => 'Electricity (TANESCO)',
        'water' => 'Water',
        'internet' => 'Internet & TV',
        'staff' => 'Staff & wages',
        'maintenance' => 'Maintenance & repairs',
        'supplies' => 'Supplies & consumables',
        'marketing' => 'Marketing & OTA commission',
        'taxes' => 'Licences & taxes',
        'other' => 'Other',
    ],
];
