<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\ReservationBlock;
use App\Services\Mis\IcalService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $view = $request->string('view')->toString() === 'week' ? 'week' : 'month';
        $anchor = $request->filled('date')
            ? CarbonImmutable::parse($request->string('date')->toString())
            : CarbonImmutable::today();

        // Build a padded grid so weeks align Monday→Sunday.
        if ($view === 'month') {
            $gridStart = $anchor->startOfMonth()->startOfWeek(CarbonImmutable::MONDAY);
            $gridEnd = $anchor->endOfMonth()->endOfWeek(CarbonImmutable::SUNDAY);
        } else {
            $gridStart = $anchor->startOfWeek(CarbonImmutable::MONDAY);
            $gridEnd = $anchor->endOfWeek(CarbonImmutable::SUNDAY);
        }

        $reservations = Reservation::active()
            ->where('check_in', '<', $gridEnd->addDay())
            ->where('check_out', '>', $gridStart)
            ->with('guest')
            ->get();

        $blocks = ReservationBlock::where('start_date', '<', $gridEnd->addDay())
            ->where('end_date', '>', $gridStart)
            ->get();

        // Map each day to the booking that owns it.
        $days = [];
        $cursor = $gridStart;
        while ($cursor->lessThanOrEqualTo($gridEnd)) {
            $state = 'free';
            $label = null;
            $ownerId = null;

            foreach ($reservations as $res) {
                if ($cursor->greaterThanOrEqualTo($res->check_in) && $cursor->lessThan($res->check_out)) {
                    $state = $res->status === 'checked_in' ? 'occupied' : 'booked';
                    $label = $res->guest_name;
                    $ownerId = $res->getRouteKey();
                    $ownerRoute = route('admin.reservations.show', $res);
                }
            }
            foreach ($blocks as $block) {
                if ($cursor->greaterThanOrEqualTo($block->start_date) && $cursor->lessThan($block->end_date)) {
                    $state = 'blocked';
                    $label = $block->typeLabel();
                    $ownerId = null;
                    $ownerRoute = null;
                }
            }

            $days[] = [
                'date' => $cursor,
                'in_month' => $view === 'week' || $cursor->month === $anchor->month,
                'state' => $state,
                'label' => $label,
                'owner' => $ownerId ?? null,
                'owner_route' => $ownerRoute ?? null,
                'today' => $cursor->isToday(),
            ];
            $cursor = $cursor->addDay();
        }

        return view('admin.calendar.index', [
            'view' => $view,
            'anchor' => $anchor,
            'gridStart' => $gridStart,
            'gridEnd' => $gridEnd,
            'days' => $days,
            'blocks' => $blocks,
            'prev' => $view === 'month' ? $anchor->subMonth()->toDateString() : $anchor->subWeek()->toDateString(),
            'next' => $view === 'month' ? $anchor->addMonth()->toDateString() : $anchor->addWeek()->toDateString(),
            'icalUrl' => route('admin.calendar.ical'),
        ]);
    }

    public function storeBlock(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'type' => ['required', Rule::in(['owner', 'maintenance', 'other'])],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $block = ReservationBlock::create($data + ['created_by' => $request->user()->id]);
        audit_log('calendar.block', $block, 'Blocked dates '.$data['start_date'].' → '.$data['end_date']);

        return back()->with('success', 'Dates blocked for '.$block->typeLabel().'.');
    }

    public function destroyBlock(ReservationBlock $block): RedirectResponse
    {
        $block->delete();
        audit_log('calendar.unblock', null, 'Removed a date block.');

        return back()->with('success', 'Date block removed.');
    }

    public function ical(IcalService $ical): Response
    {
        return response($ical->feedForRange(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'inline; filename="kililuxevilla.ics"',
        ]);
    }
}
