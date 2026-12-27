<?php

use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CalendarController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\HousekeepingController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\KeywordController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\RateController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\StayController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Management portal — office.kililuxevilla.com
|--------------------------------------------------------------------------
| The portal root redirects into the management system. The admin routes
| keep their existing names and stay reachable on every host, so the main
| domain's /admin keeps working during the transition.
*/

$officeDomain = config('site.domains.office');

if ($officeDomain) {
    Route::domain($officeDomain)->get('/', function () {
        return redirect('/admin');
    })->name('office.home');
}

/*
|--------------------------------------------------------------------------
| Admin — Management Information System (MIS)
|--------------------------------------------------------------------------
| Every {id} in these URLs is an encrypted token (see App\Support\helpers).
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.store');
    });

    Route::middleware('admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        /* M1 — Dashboard */
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        /*
        |------------------------------------------------------------------
        | In-progress modules
        |------------------------------------------------------------------
        | These modules are exposed in the sidebar but not built yet. Each
        | entry registers a real route + a lightweight "in progress" page so
        | every navigation link opens. Registered before the resource routes
        | below so paths such as guests/history are not swallowed by the
        | {guest} / {reservation} wildcards.
        */
        $placeholders = [
            // Reservations
            ['reservations/pending', 'reservations.pending', 'Pending Reservations', 'clock'],
            ['reservations/cancelled', 'reservations.cancelled', 'Cancelled Reservations', 'x'],
            ['checkouts', 'checkouts.index', 'Check-out', 'door'],
            ['calendar/availability', 'calendar.availability', 'Availability Calendar', 'calendar'],

            // Guests
            ['guests/directory', 'guests.directory', 'Guest Directory', 'list'],
            ['guests/history', 'guests.history', 'Guest History', 'clock'],
            ['guests/vip', 'guests.vip', 'VIP Guests', 'star'],
            ['guests/communications', 'guests.communications', 'Guest Communications', 'chat'],

            // Revenue
            ['revenue/overview', 'revenue.overview', 'Revenue Overview', 'chart'],
            ['revenue/monthly', 'revenue.monthly', 'Monthly Revenue', 'chart'],
            ['revenue/by-booking', 'revenue.by-booking', 'Revenue by Booking', 'chart'],
            ['revenue/occupancy', 'revenue.occupancy', 'Occupancy Rate', 'percent'],
            ['revenue/adr', 'revenue.adr', 'Average Daily Rate (ADR)', 'dollar'],
            ['revenue/revpar', 'revenue.revpar', 'RevPAR', 'percent'],
            ['revenue/forecast', 'revenue.forecast', 'Revenue Forecast', 'chart'],

            // Operations
            ['rooms', 'rooms.index', 'Room & Villa Management', 'bed'],
            ['rooms/status', 'rooms.status', 'Room Status', 'door'],
            ['housekeeping/schedule', 'housekeeping.schedule', 'Cleaning Schedule', 'calendar'],
            ['maintenance/schedule', 'maintenance.schedule', 'Maintenance Schedule', 'calendar'],
            ['incidents', 'incidents.index', 'Incident Reports', 'warning'],

            // Finance
            ['finance/overview', 'finance.overview', 'Financial Overview', 'coins'],
            ['receipts', 'receipts.index', 'Receipts', 'receipt'],
            ['refunds', 'refunds.index', 'Refunds', 'sync'],
            ['accounts', 'accounts.index', 'Accounts', 'wallet'],

            // Team
            ['departments', 'departments.index', 'Departments', 'layers'],
            ['attendance', 'attendance.index', 'Attendance', 'clock'],
            ['staff-activity', 'staff.activity', 'Staff Activity', 'clipboard'],
            ['tasks', 'tasks.index', 'Task Assignments', 'check'],

            // System
            ['website', 'website.index', 'Website Management', 'globe'],
            ['notification-settings', 'notifications.index', 'Notification Settings', 'bell'],
            ['communication-settings', 'settings.communication', 'Email & SMS Settings', 'mail'],
            ['payment-gateway', 'settings.payment-gateway', 'Payment Gateway', 'card'],
            ['backup', 'backup.index', 'Backup & Restore', 'download'],
            ['system-config', 'system.index', 'System Configuration', 'cog'],
        ];

        foreach ($placeholders as [$uri, $name, $title, $icon]) {
            Route::view($uri, 'admin.placeholder', ['title' => $title, 'icon' => $icon])->name($name);
        }

        /* M2 — Reservations & Calendar */
        Route::middleware('role:owner,manager,receptionist')->group(function () {
            Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
            Route::get('calendar/feed.ics', [CalendarController::class, 'ical'])->name('calendar.ical');
            Route::post('calendar/blocks', [CalendarController::class, 'storeBlock'])->name('calendar.blocks.store');
            Route::delete('calendar/blocks/{block}', [CalendarController::class, 'destroyBlock'])->name('calendar.blocks.destroy');

            Route::post('reservations/{reservation}/status', [ReservationController::class, 'updateStatus'])->name('reservations.status');
            Route::get('reservations/{reservation}/ical', [ReservationController::class, 'ical'])->name('reservations.ical');
            Route::resource('reservations', ReservationController::class);

            Route::get('enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('enquiries/{enquiry}', [AdminEnquiryController::class, 'show'])->name('enquiries.show');
            Route::put('enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
            Route::post('enquiries/{enquiry}/convert', [AdminEnquiryController::class, 'convert'])->name('enquiries.convert');
            Route::delete('enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');
        });

        /* M3 — Guests */
        Route::middleware('role:owner,manager,receptionist')->group(function () {
            Route::post('guests/{guest}/documents', [GuestController::class, 'storeDocument'])->name('guests.documents.store');
            Route::delete('guests/{guest}/documents/{document}', [GuestController::class, 'destroyDocument'])->name('guests.documents.destroy');
            Route::resource('guests', GuestController::class);
        });

        /* M6 — Check-in & check-out */
        Route::middleware('role:owner,manager,receptionist,housekeeping')->group(function () {
            Route::get('stays', [StayController::class, 'index'])->name('stays.index');
            Route::get('stays/create', [StayController::class, 'create'])->name('stays.create');
            Route::post('stays', [StayController::class, 'store'])->name('stays.store');
            Route::get('stays/{stay}', [StayController::class, 'show'])->name('stays.show');
            Route::put('stays/{stay}', [StayController::class, 'update'])->name('stays.update');
            Route::post('stays/{stay}/check-in', [StayController::class, 'checkIn'])->name('stays.checkin');
            Route::post('stays/{stay}/check-out', [StayController::class, 'checkOut'])->name('stays.checkout');
        });

        /* M14 — Feedback */
        Route::middleware('role:owner,manager,receptionist')->group(function () {
            Route::resource('feedback', FeedbackController::class)->except(['create', 'store']);
            Route::post('feedback/{feedback}/follow-up', [FeedbackController::class, 'followUp'])->name('feedback.follow-up');
        });

        /* M4 — Rates & pricing */
        Route::middleware('role:owner,manager')->group(function () {
            Route::get('rates', [RateController::class, 'index'])->name('rates.index');
            Route::post('rates/plans', [RateController::class, 'storePlan'])->name('rates.plans.store');
            Route::put('rates/plans/{plan}', [RateController::class, 'updatePlan'])->name('rates.plans.update');
            Route::delete('rates/plans/{plan}', [RateController::class, 'destroyPlan'])->name('rates.plans.destroy');
            Route::post('rates/seasons', [RateController::class, 'storeSeason'])->name('rates.seasons.store');
            Route::delete('rates/seasons/{season}', [RateController::class, 'destroySeason'])->name('rates.seasons.destroy');
            Route::post('rates/promos', [RateController::class, 'storePromo'])->name('rates.promos.store');
            Route::put('rates/promos/{promo}', [RateController::class, 'updatePromo'])->name('rates.promos.update');
            Route::delete('rates/promos/{promo}', [RateController::class, 'destroyPromo'])->name('rates.promos.destroy');
        });

        /* M5 — Payments, invoices & receipts */
        Route::middleware('role:owner,manager,receptionist,accountant')->group(function () {
            Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
            Route::resource('invoices', InvoiceController::class);
            Route::get('payments/daily', [PaymentController::class, 'daily'])->name('payments.daily');
            Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
            Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
            Route::post('reservations/{reservation}/reminders', [PaymentController::class, 'remind'])->name('payments.remind');
        });

        /* M7 — Housekeeping */
        Route::middleware('role:owner,manager,housekeeping')->group(function () {
            Route::post('housekeeping/{housekeeping}/status', [HousekeepingController::class, 'updateStatus'])->name('housekeeping.status');
            Route::resource('housekeeping', HousekeepingController::class)->parameters(['housekeeping' => 'housekeeping']);
            Route::post('linen', [HousekeepingController::class, 'storeLinen'])->name('linen.store');
            Route::put('linen/{linen}', [HousekeepingController::class, 'updateLinen'])->name('linen.update');
            Route::delete('linen/{linen}', [HousekeepingController::class, 'destroyLinen'])->name('linen.destroy');
        });

        /* M8 — Maintenance */
        Route::middleware('role:owner,manager,maintenance')->group(function () {
            Route::post('maintenance/{maintenance}/logs', [MaintenanceController::class, 'storeLog'])->name('maintenance.logs.store');
            Route::resource('maintenance', MaintenanceController::class)->parameters(['maintenance' => 'maintenance']);
        });

        /* M9 — Inventory, assets & suppliers */
        Route::middleware('role:owner,manager,housekeeping,maintenance')->group(function () {
            Route::post('inventory/{inventory}/movements', [InventoryController::class, 'storeMovement'])->name('inventory.movements.store');
            Route::resource('inventory', InventoryController::class);
            Route::resource('assets', AssetController::class)->parameters(['assets' => 'asset']);
        });
        Route::middleware('role:owner,manager,accountant')->group(function () {
            Route::resource('suppliers', SupplierController::class)->except(['show']);
        });

        /* M10 — Expenses & accounting */
        Route::middleware('role:owner,manager,accountant')->group(function () {
            Route::get('expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');
            Route::get('expenses/pdf', [ExpenseController::class, 'pdf'])->name('expenses.pdf');
            Route::get('expenses/{expense}/pdf', [ExpenseController::class, 'document'])->name('expenses.document');
            Route::resource('expenses', ExpenseController::class);
        });

        /* M11 — Staff & roles */
        Route::middleware('role:owner,manager')->group(function () {
            Route::resource('staff', StaffController::class)->parameters(['staff' => 'staff']);
            Route::post('staff/{staff}/salary', [StaffController::class, 'storeSalary'])->name('staff.salary.store');
            Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
            Route::delete('attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        });

        /* M12 — Reports & analytics */
        Route::middleware('role:owner,manager,accountant')->group(function () {
            Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
            Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
            Route::get('reports/{report}/export', [ReportController::class, 'export'])->name('reports.export');
        });

        /* M13 — Notifications & message templates */
        Route::middleware('role:owner,manager,receptionist')->group(function () {
            Route::get('templates', [TemplateController::class, 'index'])->name('templates.index');
            Route::get('templates/{template}/edit', [TemplateController::class, 'edit'])->name('templates.edit');
            Route::put('templates/{template}', [TemplateController::class, 'update'])->name('templates.update');
            Route::post('templates/send', [TemplateController::class, 'send'])->name('templates.send');
            Route::get('messages', [TemplateController::class, 'log'])->name('templates.log');
        });

        /* M15 — Users, security & audit */
        Route::middleware('role:owner')->group(function () {
            Route::get('roles', [UserController::class, 'roles'])->name('roles.index');
            Route::resource('users', UserController::class);
            Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
        });

        /* M16 — System settings (owner + manager) */
        Route::middleware('role:owner,manager')->group(function () {
            Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        });

        /* Marketing — SEO & keywords */
        Route::middleware('role:owner,manager')->group(function () {
            Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
            Route::get('seo/{page}/edit', [SeoController::class, 'edit'])->name('seo.edit');
            Route::put('seo/{page}', [SeoController::class, 'update'])->name('seo.update');

            Route::get('keywords', [KeywordController::class, 'index'])->name('keywords.index');
            Route::get('keywords/create', [KeywordController::class, 'create'])->name('keywords.create');
            Route::post('keywords', [KeywordController::class, 'store'])->name('keywords.store');
            Route::post('keywords/sync', [KeywordController::class, 'sync'])->name('keywords.sync');
            Route::get('keywords/{keyword}', [KeywordController::class, 'show'])->name('keywords.show');
            Route::get('keywords/{keyword}/edit', [KeywordController::class, 'edit'])->name('keywords.edit');
            Route::put('keywords/{keyword}', [KeywordController::class, 'update'])->name('keywords.update');
            Route::delete('keywords/{keyword}', [KeywordController::class, 'destroy'])->name('keywords.destroy');
        });
    });
});
