<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Guest;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTask;
use App\Models\Payment;
use App\Models\RateSeason;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class ReportController extends Controller
{
    /**
     * Whitelist of available reports — key => display metadata.
     */
    protected const REPORTS = [
        'occupancy' => ['label' => 'Occupancy', 'icon' => 'bed', 'tone' => 'brand', 'description' => 'Occupancy rate, ADR, RevPAR and booked nights across the period.'],
        'revenue' => ['label' => 'Revenue', 'icon' => 'dollar', 'tone' => 'green', 'description' => 'Revenue grouped by month, rate season or booking source.'],
        'bookings' => ['label' => 'Bookings', 'icon' => 'calendar', 'tone' => 'blue', 'description' => 'Bookings by status with cancellation analysis.'],
        'guests' => ['label' => 'Guests', 'icon' => 'users', 'tone' => 'gold', 'description' => 'Length of stay, guest origin and repeat vs new guests.'],
        'arrivals' => ['label' => 'Arrivals & departures', 'icon' => 'door', 'tone' => 'purple', 'description' => 'Expected arrivals and departures within the period.'],
        'balances' => ['label' => 'Outstanding balances', 'icon' => 'wallet', 'tone' => 'red', 'description' => 'Reservations still carrying an unpaid balance.'],
        'housekeeping' => ['label' => 'Housekeeping', 'icon' => 'broom', 'tone' => 'amber', 'description' => 'Housekeeping tasks by status and type.'],
        'maintenance' => ['label' => 'Maintenance', 'icon' => 'wrench', 'tone' => 'ink', 'description' => 'Maintenance by priority, status and cost.'],
        'expenses' => ['label' => 'Expenses', 'icon' => 'coins', 'tone' => 'ink', 'description' => 'Operating expenses grouped by category.'],
        'profit' => ['label' => 'Profit & loss', 'icon' => 'chart', 'tone' => 'green', 'description' => 'Monthly income against expenses and net profit.'],
    ];

    public function index(): View
    {
        return view('admin.reports.index', [
            'reports' => self::REPORTS,
        ]);
    }

    public function show(Request $request, string $report): View
    {
        $context = $this->resolve($request, $report);

        return view('admin.reports.show', $context + ['reports' => self::REPORTS]);
    }

    public function export(Request $request, string $report): HttpResponse
    {
        $context = $this->resolve($request, $report);
        $filename = 'klv-'.$report.'-'.$context['filters']['from'].'_to_'.$context['filters']['to'];

        if ($request->string('format')->toString() === 'pdf') {
            return Pdf::loadView('admin.reports.export', $context + ['reports' => self::REPORTS])
                ->setOption('isPhpEnabled', true)
                ->download($filename.'.pdf');
        }

        $rows = $this->csvRows($context['data']);

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename.'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * Build the shared view/export context for a report.
     *
     * @return array<string, mixed>
     */
    protected function resolve(Request $request, string $report): array
    {
        abort_unless(isset(self::REPORTS[$report]), 404);

        $from = $request->date('from')
            ? CarbonImmutable::parse($request->date('from')->toDateString())
            : CarbonImmutable::today()->startOfYear();
        $to = $request->date('to')
            ? CarbonImmutable::parse($request->date('to')->toDateString())
            : CarbonImmutable::today();
        if ($to->lessThan($from)) {
            $to = $from;
        }

        $group = $request->filled('group') && in_array($request->string('group')->toString(), ['month', 'season', 'source'], true)
            ? $request->string('group')->toString()
            : 'month';

        return [
            'report' => $report,
            'meta' => self::REPORTS[$report],
            'data' => $this->reportData($report, $from, $to, $group),
            'from' => $from,
            'to' => $to,
            'group' => $group,
            'filters' => ['from' => $from->toDateString(), 'to' => $to->toDateString(), 'group' => $group],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function reportData(string $report, CarbonImmutable $from, CarbonImmutable $to, string $group): array
    {
        return match ($report) {
            'occupancy' => $this->occupancy($from, $to),
            'revenue' => $this->revenue($from, $to, $group),
            'bookings' => $this->bookings($from, $to),
            'guests' => $this->guests($from, $to),
            'arrivals' => $this->arrivals($from, $to),
            'balances' => $this->balances($from, $to),
            'housekeeping' => $this->housekeeping($from, $to),
            'maintenance' => $this->maintenance($from, $to),
            'expenses' => $this->expenses($from, $to),
            'profit' => $this->profit($from, $to),
        };
    }

    /*
    |--------------------------------------------------------------------------
    | Individual reports
    |--------------------------------------------------------------------------
    */

    /**
     * @return array<string, mixed>
     */
    protected function occupancy(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $available = (int) $from->diffInDays($to) + 1;

        $reservations = Reservation::with('guest')
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->where('check_in', '<=', $to->toDateString())
            ->where('check_out', '>', $from->toDateString())
            ->orderBy('check_in')
            ->get();

        $occupied = 0;
        $byMonth = [];
        foreach ($reservations as $res) {
            $start = $res->check_in->greaterThan($from) ? $res->check_in : $from;
            $end = $res->check_out->lessThan($to->addDay()) ? $res->check_out : $to->addDay();
            $nights = (int) round($start->diffInDays($end));
            if ($nights <= 0) {
                continue;
            }
            $occupied += $nights;
            $key = $res->check_in->format('Y-m');
            $byMonth[$key] = ($byMonth[$key] ?? 0) + $nights;
        }

        $revenue = (float) $reservations->sum('total');
        $rate = $available > 0 ? $occupied / $available : 0;
        $adr = $occupied > 0 ? $revenue / $occupied : 0;
        $revpar = $available > 0 ? $revenue / $available : 0;

        $bars = [];
        foreach ($byMonth as $key => $value) {
            $bars[] = ['label' => CarbonImmutable::parse($key.'-01')->format('M Y'), 'value' => $value];
        }

        $rows = $reservations->map(fn ($res) => [
            $res->reference,
            $res->guest_name,
            $res->check_in->format('j M').' → '.$res->check_out->format('j M Y'),
            (int) $res->nights,
            $res->statusLabel(),
            (float) $res->total,
        ])->all();

        return [
            'stats' => [
                ['label' => 'Occupancy rate', 'value' => $rate, 'format' => 'percent', 'tone' => 'brand', 'icon' => 'percent'],
                ['label' => 'Occupied nights', 'value' => $occupied, 'format' => 'number', 'tone' => 'blue', 'icon' => 'bed'],
                ['label' => 'Available nights', 'value' => $available, 'format' => 'number', 'tone' => 'ink', 'icon' => 'calendar'],
                ['label' => 'ADR', 'value' => $adr, 'format' => 'money', 'tone' => 'gold', 'icon' => 'dollar'],
                ['label' => 'RevPAR', 'value' => $revpar, 'format' => 'money', 'tone' => 'green', 'icon' => 'chart'],
                ['label' => 'Room revenue', 'value' => $revenue, 'format' => 'money', 'tone' => 'green', 'icon' => 'wallet'],
            ],
            'chart' => ['title' => 'Occupied nights by month', 'format' => 'number', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Stays in period',
                    'columns' => $this->columns(['Reference' => 'text', 'Guest' => 'text', 'Stay' => 'text', 'Nights' => 'number', 'Status' => 'text', 'Total' => 'money']),
                    'rows' => $rows,
                    'total' => ['', '', '', $occupied, '', $revenue],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function revenue(CarbonImmutable $from, CarbonImmutable $to, string $group): array
    {
        $rows = [];
        $total = 0;
        $note = null;
        $heading = 'Period';

        if ($group === 'month') {
            $payments = Payment::where('paid_on', '>=', $from->toDateString())
                ->where('paid_on', '<=', $to->toDateString())
                ->whereNotIn('type', ['refund'])
                ->get();

            $cursor = $from->startOfMonth();
            $last = $to->startOfMonth();
            while ($cursor->lessThanOrEqualTo($last)) {
                $key = $cursor->format('Y-m');
                $month = $payments->filter(fn ($p) => $p->paid_on->format('Y-m') === $key);
                $rows[] = [$cursor->format('M Y'), $month->count(), (float) $month->sum('amount')];
                $total += (float) $month->sum('amount');
                $cursor = $cursor->addMonth();
            }
            $note = 'Cash collected (payments, excluding refunds) by month.';
            $heading = 'Month';
        } else {
            $reservations = Reservation::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
                ->whereBetween('check_in', [$from->toDateString(), $to->toDateString()])
                ->get();

            $groups = [];
            if ($group === 'season') {
                $seasons = RateSeason::where('active', true)->get();
                foreach ($reservations as $res) {
                    $name = 'Standard';
                    foreach ($seasons as $season) {
                        if ($season->start_date && $season->end_date && $res->check_in->betweenIncluded($season->start_date, $season->end_date)) {
                            $name = $season->name;
                            break;
                        }
                    }
                    $groups[$name]['count'] = ($groups[$name]['count'] ?? 0) + 1;
                    $groups[$name]['sum'] = ($groups[$name]['sum'] ?? 0) + (float) $res->total;
                }
                $note = 'Booked value grouped by rate season.';
                $heading = 'Season';
            } else {
                foreach ($reservations as $res) {
                    $name = $res->sourceLabel();
                    $groups[$name]['count'] = ($groups[$name]['count'] ?? 0) + 1;
                    $groups[$name]['sum'] = ($groups[$name]['sum'] ?? 0) + (float) $res->total;
                }
                $note = 'Booked value by booking source.';
                $heading = 'Source';
            }

            foreach ($groups as $name => $agg) {
                $rows[] = [$name, $agg['count'], $agg['sum']];
                $total += $agg['sum'];
            }
        }

        $bars = array_map(fn ($row) => ['label' => $row[0], 'value' => $row[2]], $rows);
        $transactions = array_sum(array_map(fn ($row) => $row[1], $rows));

        return [
            'stats' => [
                ['label' => 'Total revenue', 'value' => $total, 'format' => 'money', 'tone' => 'green', 'icon' => 'dollar'],
                ['label' => 'Bookings / payments', 'value' => $transactions, 'format' => 'number', 'tone' => 'blue', 'icon' => 'receipt'],
                ['label' => 'Average', 'value' => count($rows) > 0 ? $total / count($rows) : 0, 'format' => 'money', 'tone' => 'gold', 'icon' => 'chart'],
            ],
            'chart' => ['title' => 'Revenue by '.strtolower($heading), 'format' => 'money', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Revenue by '.strtolower($heading),
                    'columns' => $this->columns([$heading => 'text', 'Count' => 'number', 'Revenue' => 'money']),
                    'rows' => $rows,
                    'total' => ['Total', $transactions, $total],
                ],
            ],
            'notes' => $note ? [$note] : [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function bookings(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $reservations = Reservation::whereBetween('check_in', [$from->toDateString(), $to->toDateString()])->get();
        $total = $reservations->count();

        $rows = [];
        $bars = [];
        foreach (config('mis.reservation_statuses') as $key => $label) {
            $count = $reservations->where('status', $key)->count();
            $rows[] = [$label, $count, $total > 0 ? $count / $total : 0];
            $bars[] = ['label' => $label, 'value' => $count];
        }

        $cancelled = $reservations->where('status', 'cancelled')->count();
        $rate = $total > 0 ? $cancelled / $total : 0;
        $revenue = (float) $reservations->sum('total');

        return [
            'stats' => [
                ['label' => 'Total bookings', 'value' => $total, 'format' => 'number', 'tone' => 'brand', 'icon' => 'calendar'],
                ['label' => 'Cancelled', 'value' => $cancelled, 'format' => 'number', 'tone' => 'red', 'icon' => 'x'],
                ['label' => 'Cancellation rate', 'value' => $rate, 'format' => 'percent', 'tone' => 'amber', 'icon' => 'percent'],
                ['label' => 'Booked value', 'value' => $revenue, 'format' => 'money', 'tone' => 'green', 'icon' => 'wallet'],
            ],
            'chart' => ['title' => 'Bookings by status', 'format' => 'number', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Bookings by status',
                    'columns' => $this->columns(['Status' => 'text', 'Bookings' => 'number', 'Share' => 'percent']),
                    'rows' => $rows,
                    'total' => ['Total', $total, 1.0],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function guests(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $reservations = Reservation::with('guest')
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->whereBetween('check_in', [$from->toDateString(), $to->toDateString()])
            ->get();

        $buckets = ['1 night' => 0, '2 nights' => 0, '3–4 nights' => 0, '5–7 nights' => 0, '8+ nights' => 0];
        $nightsTotal = 0;
        $countries = [];
        foreach ($reservations as $res) {
            $nights = (int) $res->nights;
            $nightsTotal += $nights;
            if ($nights <= 1) {
                $buckets['1 night']++;
            } elseif ($nights === 2) {
                $buckets['2 nights']++;
            } elseif ($nights <= 4) {
                $buckets['3–4 nights']++;
            } elseif ($nights <= 7) {
                $buckets['5–7 nights']++;
            } else {
                $buckets['8+ nights']++;
            }
            $country = $res->guest->country ?: 'Unknown';
            $countries[$country] = ($countries[$country] ?? 0) + 1;
        }
        arsort($countries);

        $guestIds = $reservations->pluck('guest_id')->filter()->unique();
        $repeat = Guest::whereIn('id', $guestIds)->where('total_stays', '>', 1)->count();
        $new = $guestIds->count() - $repeat;
        $avgLos = $reservations->count() > 0 ? $nightsTotal / $reservations->count() : 0;

        $bucketRows = [];
        $bars = [];
        foreach ($buckets as $label => $count) {
            $bucketRows[] = [$label, $count, $reservations->count() > 0 ? $count / $reservations->count() : 0];
            $bars[] = ['label' => $label, 'value' => $count];
        }

        $countryRows = [];
        foreach ($countries as $country => $count) {
            $countryRows[] = [$country, $count];
        }

        return [
            'stats' => [
                ['label' => 'Guests served', 'value' => $guestIds->count(), 'format' => 'number', 'tone' => 'brand', 'icon' => 'users'],
                ['label' => 'Repeat guests', 'value' => $repeat, 'format' => 'number', 'tone' => 'gold', 'icon' => 'star'],
                ['label' => 'New guests', 'value' => $new, 'format' => 'number', 'tone' => 'blue', 'icon' => 'sparkles'],
                ['label' => 'Avg. length of stay', 'value' => $avgLos, 'format' => 'number', 'tone' => 'ink', 'icon' => 'bed'],
            ],
            'chart' => ['title' => 'Length of stay distribution', 'format' => 'number', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Length of stay',
                    'columns' => $this->columns(['Nights' => 'text', 'Stays' => 'number', 'Share' => 'percent']),
                    'rows' => $bucketRows,
                    'total' => ['Total', $reservations->count(), 1.0],
                ],
                [
                    'title' => 'Guest origin',
                    'columns' => $this->columns(['Country' => 'text', 'Stays' => 'number']),
                    'rows' => $countryRows,
                    'total' => ['Total', $reservations->count()],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function arrivals(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $arrivals = Reservation::with('guest')
            ->whereBetween('check_in', [$from->toDateString(), $to->toDateString()])
            ->orderBy('check_in')
            ->get();

        $departures = Reservation::with('guest')
            ->whereBetween('check_out', [$from->toDateString(), $to->toDateString()])
            ->orderBy('check_out')
            ->get();

        $arrivalRows = $arrivals->map(fn ($res) => [
            $res->check_in->format('j M Y'),
            $res->guest_name,
            $res->adults + $res->children,
            $res->statusLabel(),
            (float) $res->total,
        ])->all();

        $departureRows = $departures->map(fn ($res) => [
            $res->check_out->format('j M Y'),
            $res->guest_name,
            $res->statusLabel(),
            (float) $res->balance,
        ])->all();

        $guestsArriving = (int) $arrivals->sum(fn ($res) => $res->adults + $res->children);

        return [
            'stats' => [
                ['label' => 'Arrivals', 'value' => $arrivals->count(), 'format' => 'number', 'tone' => 'brand', 'icon' => 'door'],
                ['label' => 'Departures', 'value' => $departures->count(), 'format' => 'number', 'tone' => 'purple', 'icon' => 'key'],
                ['label' => 'Guests arriving', 'value' => $guestsArriving, 'format' => 'number', 'tone' => 'blue', 'icon' => 'users'],
                ['label' => 'Balance on departures', 'value' => (float) $departures->sum('balance'), 'format' => 'money', 'tone' => 'red', 'icon' => 'wallet'],
            ],
            'chart' => null,
            'tables' => [
                [
                    'title' => 'Arrivals',
                    'columns' => $this->columns(['Date' => 'text', 'Guest' => 'text', 'Guests' => 'number', 'Status' => 'text', 'Total' => 'money']),
                    'rows' => $arrivalRows,
                    'total' => null,
                ],
                [
                    'title' => 'Departures',
                    'columns' => $this->columns(['Date' => 'text', 'Guest' => 'text', 'Status' => 'text', 'Balance' => 'money']),
                    'rows' => $departureRows,
                    'total' => null,
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function balances(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $reservations = Reservation::with('guest')
            ->where('balance', '>', 0)
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
            ->orderByDesc('balance')
            ->get();

        $rows = $reservations->map(fn ($res) => [
            $res->guest_name,
            $res->reference,
            $res->check_in->format('j M Y'),
            $res->statusLabel(),
            (float) $res->total,
            (float) $res->paid,
            (float) $res->balance,
        ])->all();

        $total = (float) $reservations->sum('balance');

        return [
            'stats' => [
                ['label' => 'Total outstanding', 'value' => $total, 'format' => 'money', 'tone' => 'red', 'icon' => 'wallet'],
                ['label' => 'Bookings owing', 'value' => $reservations->count(), 'format' => 'number', 'tone' => 'amber', 'icon' => 'receipt'],
                ['label' => 'Average balance', 'value' => $reservations->count() > 0 ? $total / $reservations->count() : 0, 'format' => 'money', 'tone' => 'ink', 'icon' => 'chart'],
            ],
            'chart' => null,
            'tables' => [
                [
                    'title' => 'Outstanding balances',
                    'columns' => $this->columns(['Guest' => 'text', 'Reference' => 'text', 'Check-in' => 'text', 'Status' => 'text', 'Total' => 'money', 'Paid' => 'money', 'Balance' => 'money']),
                    'rows' => $rows,
                    'total' => ['', '', '', 'Total', (float) $reservations->sum('total'), (float) $reservations->sum('paid'), $total],
                ],
            ],
            'notes' => ['Outstanding balances as of '.$to->format('j M Y').'.'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function housekeeping(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $tasks = HousekeepingTask::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->get();
        $total = $tasks->count();

        $statusRows = [];
        $bars = [];
        foreach (config('mis.housekeeping_statuses') as $key => $label) {
            $count = $tasks->where('status', $key)->count();
            $statusRows[] = [$label, $count, $total > 0 ? $count / $total : 0];
        }

        $typeRows = [];
        foreach (config('mis.housekeeping_types') as $key => $label) {
            $count = $tasks->where('type', $key)->count();
            $typeRows[] = [$label, $count];
            $bars[] = ['label' => $label, 'value' => $count];
        }

        $completed = $tasks->whereNotNull('completed_at')->count();
        $open = $total - $completed;

        return [
            'stats' => [
                ['label' => 'Tasks', 'value' => $total, 'format' => 'number', 'tone' => 'brand', 'icon' => 'broom'],
                ['label' => 'Completed', 'value' => $completed, 'format' => 'number', 'tone' => 'green', 'icon' => 'check'],
                ['label' => 'Open', 'value' => $open, 'format' => 'number', 'tone' => 'amber', 'icon' => 'clock'],
                ['label' => 'Completion rate', 'value' => $total > 0 ? $completed / $total : 0, 'format' => 'percent', 'tone' => 'blue', 'icon' => 'percent'],
            ],
            'chart' => ['title' => 'Tasks by type', 'format' => 'number', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Tasks by status',
                    'columns' => $this->columns(['Status' => 'text', 'Tasks' => 'number', 'Share' => 'percent']),
                    'rows' => $statusRows,
                    'total' => ['Total', $total, 1.0],
                ],
                [
                    'title' => 'Tasks by type',
                    'columns' => $this->columns(['Type' => 'text', 'Tasks' => 'number']),
                    'rows' => $typeRows,
                    'total' => ['Total', $total],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function maintenance(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $tasks = MaintenanceTask::whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()])->get();
        $total = $tasks->count();

        $priorityRows = [];
        foreach (config('mis.maintenance_priorities') as $key => $label) {
            $priorityRows[] = [$label, $tasks->where('priority', $key)->count()];
        }

        $statusRows = [];
        foreach (config('mis.maintenance_statuses') as $key => $label) {
            $statusRows[] = [$label, $tasks->where('status', $key)->count()];
        }

        $categoryRows = [];
        $bars = [];
        foreach (config('mis.maintenance_categories') as $key => $label) {
            $count = $tasks->where('category', $key)->count();
            $categoryRows[] = [$label, $count];
            $bars[] = ['label' => $label, 'value' => $count];
        }

        $estimated = (float) $tasks->sum('estimated_cost');
        $actual = (float) $tasks->sum('actual_cost');
        $open = $tasks->whereIn('status', ['open', 'in_progress'])->count();
        $overdue = $tasks->filter(fn ($task) => $task->isOverdue())->count();

        return [
            'stats' => [
                ['label' => 'Tasks', 'value' => $total, 'format' => 'number', 'tone' => 'brand', 'icon' => 'wrench'],
                ['label' => 'Open', 'value' => $open, 'format' => 'number', 'tone' => 'amber', 'icon' => 'clock'],
                ['label' => 'Overdue', 'value' => $overdue, 'format' => 'number', 'tone' => 'red', 'icon' => 'warning'],
                ['label' => 'Estimated cost', 'value' => $estimated, 'format' => 'money', 'tone' => 'ink', 'icon' => 'coins'],
                ['label' => 'Actual cost', 'value' => $actual, 'format' => 'money', 'tone' => 'gold', 'icon' => 'dollar'],
            ],
            'chart' => ['title' => 'Tasks by category', 'format' => 'number', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Tasks by priority',
                    'columns' => $this->columns(['Priority' => 'text', 'Tasks' => 'number']),
                    'rows' => $priorityRows,
                    'total' => ['Total', $total],
                ],
                [
                    'title' => 'Tasks by status',
                    'columns' => $this->columns(['Status' => 'text', 'Tasks' => 'number']),
                    'rows' => $statusRows,
                    'total' => ['Total', $total],
                ],
                [
                    'title' => 'Tasks by category',
                    'columns' => $this->columns(['Category' => 'text', 'Tasks' => 'number']),
                    'rows' => $categoryRows,
                    'total' => ['Total', $total],
                ],
                [
                    'title' => 'Costs',
                    'columns' => $this->columns(['Measure' => 'text', 'Amount' => 'money']),
                    'rows' => [['Estimated cost', $estimated], ['Actual cost', $actual], ['Variance', $estimated - $actual]],
                    'total' => null,
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function expenses(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $expenses = Expense::whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->get();
        $total = (float) $expenses->sum('amount');

        $groups = [];
        foreach ($expenses as $expense) {
            $name = $expense->categoryLabel();
            $groups[$name] = ($groups[$name] ?? 0) + (float) $expense->amount;
        }
        arsort($groups);

        $rows = [];
        $bars = [];
        foreach ($groups as $name => $sum) {
            $rows[] = [$name, $sum, $total > 0 ? $sum / $total : 0];
            $bars[] = ['label' => $name, 'value' => $sum];
        }

        return [
            'stats' => [
                ['label' => 'Total spend', 'value' => $total, 'format' => 'money', 'tone' => 'red', 'icon' => 'coins'],
                ['label' => 'Entries', 'value' => $expenses->count(), 'format' => 'number', 'tone' => 'blue', 'icon' => 'receipt'],
                ['label' => 'Categories', 'value' => count($groups), 'format' => 'number', 'tone' => 'ink', 'icon' => 'layers'],
                ['label' => 'Average entry', 'value' => $expenses->count() > 0 ? $total / $expenses->count() : 0, 'format' => 'money', 'tone' => 'gold', 'icon' => 'chart'],
            ],
            'chart' => ['title' => 'Expenses by category', 'format' => 'money', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Expenses by category',
                    'columns' => $this->columns(['Category' => 'text', 'Amount' => 'money', 'Share' => 'percent']),
                    'rows' => $rows,
                    'total' => ['Total', $total, 1.0],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function profit(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $payments = Payment::whereNotIn('type', ['refund'])
            ->whereBetween('paid_on', [$from->toDateString(), $to->toDateString()])
            ->get();
        $expenses = Expense::whereBetween('spent_on', [$from->toDateString(), $to->toDateString()])->get();

        $rows = [];
        $bars = [];
        $incomeTotal = 0.0;
        $expenseTotal = 0.0;

        $cursor = $from->startOfMonth();
        $last = $to->startOfMonth();
        while ($cursor->lessThanOrEqualTo($last)) {
            $key = $cursor->format('Y-m');
            $income = (float) $payments->filter(fn ($p) => $p->paid_on->format('Y-m') === $key)->sum('amount');
            $spend = (float) $expenses->filter(fn ($e) => $e->spent_on->format('Y-m') === $key)->sum('amount');
            $net = $income - $spend;
            $rows[] = [$cursor->format('M Y'), $income, $spend, $net];
            $bars[] = ['label' => $cursor->format('M Y'), 'value' => $net];
            $incomeTotal += $income;
            $expenseTotal += $spend;
            $cursor = $cursor->addMonth();
        }

        $net = $incomeTotal - $expenseTotal;
        $margin = $incomeTotal > 0 ? $net / $incomeTotal : 0;

        return [
            'stats' => [
                ['label' => 'Total income', 'value' => $incomeTotal, 'format' => 'money', 'tone' => 'green', 'icon' => 'dollar'],
                ['label' => 'Total expenses', 'value' => $expenseTotal, 'format' => 'money', 'tone' => 'red', 'icon' => 'coins'],
                ['label' => 'Net profit', 'value' => $net, 'format' => 'money', 'tone' => $net >= 0 ? 'brand' : 'red', 'icon' => 'chart'],
                ['label' => 'Profit margin', 'value' => $margin, 'format' => 'percent', 'tone' => 'gold', 'icon' => 'percent'],
            ],
            'chart' => ['title' => 'Net profit by month', 'format' => 'money', 'bars' => $bars],
            'tables' => [
                [
                    'title' => 'Profit & loss by month',
                    'columns' => $this->columns(['Month' => 'text', 'Income' => 'money', 'Expenses' => 'money', 'Net' => 'money']),
                    'rows' => $rows,
                    'total' => ['Total', $incomeTotal, $expenseTotal, $net],
                ],
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    /**
     * @param  array<string, string>  $map  column label => type
     * @return array<int, array<string, string>>
     */
    protected function columns(array $map): array
    {
        $columns = [];
        foreach ($map as $label => $type) {
            $columns[] = ['label' => $label, 'type' => $type];
        }

        return $columns;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int, array<int, string>>
     */
    protected function csvRows(array $data): array
    {
        $rows = [];

        foreach (($data['stats'] ?? []) as $stat) {
            $rows[] = [$stat['label'], $this->csvValue($stat['value'], $stat['format'])];
        }

        foreach (($data['tables'] ?? []) as $table) {
            $rows[] = [];
            $rows[] = [$table['title']];
            $rows[] = array_map(fn ($col) => $col['label'], $table['columns']);

            foreach ($table['rows'] as $row) {
                $cells = [];
                foreach ($table['columns'] as $i => $col) {
                    $cells[] = $this->csvValue($row[$i] ?? '', $col['type']);
                }
                $rows[] = $cells;
            }

            if (! empty($table['total'])) {
                $cells = [];
                foreach ($table['columns'] as $i => $col) {
                    $cells[] = $this->csvValue($table['total'][$i] ?? '', $col['type']);
                }
                $rows[] = $cells;
            }
        }

        return $rows;
    }

    protected function csvValue(mixed $value, string $type): string
    {
        if ($value === null) {
            return '';
        }

        return match ($type) {
            'money' => number_format((float) $value, 2, '.', ''),
            'percent' => number_format((float) $value * 100, 2, '.', '').'%',
            default => (string) $value,
        };
    }
}
