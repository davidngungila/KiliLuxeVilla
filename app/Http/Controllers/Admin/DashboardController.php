<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Expense;
use App\Models\Feedback;
use App\Models\HousekeepingTask;
use App\Models\InventoryItem;
use App\Models\MaintenanceTask;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationBlock;
use App\Models\SeoMeta;
use App\Services\SearchConsole\KeywordMetricsSyncer;
use App\Services\Seo\SeoManager;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(KeywordMetricsSyncer $syncer): View
    {
        $today = CarbonImmutable::today();
        $monthStart = $today->startOfMonth();
        $yearStart = $today->startOfYear();

        /* Arrivals & departures -------------------------------------------------- */
        $arrivals = Reservation::with('guest')
            ->whereDate('check_in', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('guest_name')
            ->get();

        $departures = Reservation::with('guest')
            ->whereDate('check_out', $today)
            ->whereIn('status', ['checked_in', 'confirmed'])
            ->orderBy('guest_name')
            ->get();

        /* Occupancy -------------------------------------------------------------- */
        $inHouse = Reservation::with(['guest', 'stay'])
            ->where('status', 'checked_in')
            ->orderBy('check_out')
            ->get();

        $upcoming = Reservation::with('guest')
            ->where('check_in', '>', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('check_in')
            ->limit(8)
            ->get();

        /* Revenue ---------------------------------------------------------------- */
        $revenueToday = (float) Payment::whereDate('paid_on', $today)->where('type', '!=', 'refund')->sum('amount');
        $revenueMonth = (float) Payment::where('paid_on', '>=', $monthStart)->where('type', '!=', 'refund')->sum('amount');
        $revenueYear = (float) Payment::where('paid_on', '>=', $yearStart)->where('type', '!=', 'refund')->sum('amount');
        $expenseMonth = (float) Expense::where('spent_on', '>=', $monthStart)->sum('amount');

        /* Attention lists -------------------------------------------------------- */
        $pendingEnquiries = Enquiry::where('status', 'new')->latest()->limit(6)->get();
        $unconfirmed = Reservation::with('guest')
            ->where('status', 'pending')
            ->orderBy('check_in')
            ->limit(6)
            ->get();
        $outstanding = Reservation::with('guest')
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->where('balance', '>', 0)
            ->orderByDesc('balance')
            ->limit(6)
            ->get();
        $openHousekeeping = HousekeepingTask::with('assignee')
            ->whereNotIn('status', ['done', 'ready'])
            ->orderBy('due_date')
            ->limit(6)
            ->get();
        $openMaintenance = MaintenanceTask::with('assignee')
            ->whereIn('status', ['open', 'in_progress'])
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 ELSE 4 END")
            ->limit(6)
            ->get();
        $lowStock = InventoryItem::query()
            ->whereColumn('quantity', '<=', 'reorder_level')
            ->orderBy('name')
            ->limit(6)
            ->get();

        /* 30-day calendar snapshot ---------------------------------------------- */
        $windowEnd = $today->addDays(30);
        $calendarReservations = Reservation::active()
            ->where('check_in', '<', $windowEnd)
            ->where('check_out', '>', $today)
            ->get(['check_in', 'check_out', 'status']);
        $calendarBlocks = ReservationBlock::where('start_date', '<', $windowEnd)
            ->where('end_date', '>', $today)
            ->get();

        $snapshot = [];
        for ($i = 0; $i < 30; $i++) {
            $day = $today->addDays($i);
            $state = 'free';

            foreach ($calendarReservations as $res) {
                if ($day->betweenIncluded($res->check_in, $res->check_out->subDay()) && $res->check_in <= $day && $res->check_out > $day) {
                    $state = $res->status === 'checked_in' ? 'occupied' : 'booked';
                }
            }
            foreach ($calendarBlocks as $block) {
                if ($day->greaterThanOrEqualTo($block->start_date) && $day->lessThan($block->end_date)) {
                    $state = 'blocked';
                }
            }

            $snapshot[] = ['date' => $day, 'state' => $state];
        }

        $occupancyRate = $inHouse->count() > 0 ? min(100, (int) round(($inHouse->sum('adults') + $inHouse->sum('children')) / max(1, (int) config('site.villa.max_guests', 8)) * 100)) : 0;

        /* Dashboard charts ------------------------------------------------------ */
        $bookingsByMonth = [];
        for ($i = 6; $i >= 0; $i--) {
            $month = $today->subMonths($i);
            $bookingsByMonth[] = [
                'label' => $month->format('M'),
                'count' => Reservation::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
            ];
        }

        $statusBreakdown = Reservation::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->orderByDesc('aggregate')
            ->pluck('aggregate', 'status');

        $recentBookings = Reservation::with('guest')->latest()->limit(5)->get();

        return view('admin.dashboard', [
            'today' => $today,
            'arrivals' => $arrivals,
            'departures' => $departures,
            'inHouse' => $inHouse,
            'upcoming' => $upcoming,
            'revenueToday' => $revenueToday,
            'revenueMonth' => $revenueMonth,
            'revenueYear' => $revenueYear,
            'expenseMonth' => $expenseMonth,
            'pendingEnquiries' => $pendingEnquiries,
            'unconfirmed' => $unconfirmed,
            'outstanding' => $outstanding,
            'outstandingTotal' => (float) Reservation::where('balance', '>', 0)->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])->sum('balance'),
            'openHousekeeping' => $openHousekeeping,
            'openMaintenance' => $openMaintenance,
            'lowStock' => $lowStock,
            'snapshot' => $snapshot,
            'newFeedback' => Feedback::where('status', 'new')->count(),
            'occupancyRate' => $occupancyRate,
            'bookingsByMonth' => $bookingsByMonth,
            'statusBreakdown' => $statusBreakdown,
            'recentBookings' => $recentBookings,
            'seoStats' => [
                'indexedPages' => SeoMeta::count(),
                'totalPages' => count(SeoManager::pageKeys()),
                'keywords' => DB::table('keywords')->count(),
                'gscConfigured' => $syncer->configured(),
            ],
        ]);
    }
}
