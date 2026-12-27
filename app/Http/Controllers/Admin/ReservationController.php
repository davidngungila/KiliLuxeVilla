<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\RatePlan;
use App\Models\Reservation;
use App\Services\Mis\AvailabilityService;
use App\Services\Mis\IcalService;
use App\Services\Mis\NotificationService;
use App\Services\Mis\PricingService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = Reservation::with(['guest', 'stay'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('source'), fn ($q) => $q->where('source', $request->string('source')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('guest_name', 'like', $term)
                    ->orWhere('reference', 'like', $term)
                    ->orWhere('guest_email', 'like', $term)
                    ->orWhere('guest_phone', 'like', $term));
            })
            ->orderByDesc('check_in')
            ->paginate(20)
            ->withQueryString();

        // One page covers every state, so surface a count per status tab.
        $counts = Reservation::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.reservations.index', [
            'reservations' => $reservations,
            'statuses' => config('mis.reservation_statuses'),
            'sources' => config('mis.reservation_sources'),
            'counts' => $counts,
            'total' => (int) $counts->sum(),
            'filters' => $request->only('status', 'source', 'q'),
        ]);
    }

    public function create(Request $request): View
    {
        $reservation = new Reservation([
            'source' => 'phone',
            'status' => 'pending',
            'adults' => 2,
            'children' => 0,
            'check_in' => $request->date('check_in') ?? CarbonImmutable::today(),
            'check_out' => $request->date('check_out') ?? CarbonImmutable::tomorrow(),
        ]);

        return view('admin.reservations.form', $this->formData($reservation));
    }

    public function store(Request $request, PricingService $pricing, AvailabilityService $availability): RedirectResponse
    {
        $data = $this->validated($request);

        $check = $availability->check($data['check_in'], $data['check_out']);
        if (! $check['available'] && in_array($data['status'], ['pending', 'confirmed', 'checked_in'], true)) {
            return back()->withInput()->with('error', $check['message']);
        }

        $quote = $pricing->quote(
            $data['check_in'], $data['check_out'], $data['adults'], $data['children'],
            $data['promo_code'] ?? null,
        );

        $reservation = new Reservation($data);
        $reservation->reference = Reservation::nextReference();
        $reservation->applyQuote($quote);
        $reservation->currency = $quote['currency'];
        $reservation->created_by = $request->user()->id;
        if ($data['status'] === 'confirmed') {
            $reservation->confirmed_at = now();
        }
        $reservation->save();

        $reservation->logStatus($data['status'], 'Booking created.');
        $this->syncGuest($reservation);
        audit_log('reservation.created', $reservation, 'Created '.$reservation->reference);

        if (($data['send_confirmation'] ?? false) && $reservation->status === 'confirmed') {
            app(NotificationService::class)->send('booking_confirmed', $reservation);
        }

        return redirect()->route('admin.reservations.show', $reservation)
            ->with('success', 'Reservation '.$reservation->reference.' created.');
    }

    public function show(Reservation $reservation): View
    {
        $reservation->load(['guest.documents', 'payments', 'invoices.items', 'stay', 'statusHistory.user', 'feedback']);

        return view('admin.reservations.show', [
            'reservation' => $reservation,
            'statuses' => config('mis.reservation_statuses'),
            'paymentMethods' => config('mis.payment_methods'),
            'paymentTypes' => config('mis.payment_types'),
        ]);
    }

    public function edit(Reservation $reservation): View
    {
        return view('admin.reservations.form', $this->formData($reservation));
    }

    public function update(Request $request, Reservation $reservation, PricingService $pricing, AvailabilityService $availability): RedirectResponse
    {
        $data = $this->validated($request);

        $check = $availability->check($data['check_in'], $data['check_out'], $reservation->id);
        if (! $check['available'] && in_array($data['status'], ['pending', 'confirmed', 'checked_in'], true)) {
            return back()->withInput()->with('error', $check['message']);
        }

        $previousStatus = $reservation->status;

        $quote = $pricing->quote($data['check_in'], $data['check_out'], $data['adults'], $data['children'], $data['promo_code'] ?? null);

        $reservation->fill($data);
        $reservation->applyQuote($quote);
        $reservation->currency = $quote['currency'];
        if ($data['status'] === 'confirmed' && ! $reservation->confirmed_at) {
            $reservation->confirmed_at = now();
        }
        $reservation->save();

        if ($previousStatus !== $reservation->status) {
            $reservation->logStatus($reservation->status, 'Status changed from '.$previousStatus.'.');
        }

        $this->syncGuest($reservation);
        audit_log('reservation.updated', $reservation, 'Updated '.$reservation->reference);

        return redirect()->route('admin.reservations.show', $reservation)
            ->with('success', 'Reservation updated.');
    }

    public function updateStatus(Request $request, Reservation $reservation, NotificationService $notify): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('mis.reservation_statuses')))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $reservation->status = $data['status'];

        if ($data['status'] === 'confirmed' && ! $reservation->confirmed_at) {
            $reservation->confirmed_at = now();
        }
        if ($data['status'] === 'cancelled') {
            $reservation->cancelled_at = now();
            $reservation->cancellation_reason = $data['note'] ?? $reservation->cancellation_reason;
        }

        $reservation->save();
        $reservation->logStatus($data['status'], $data['note'] ?? null);
        audit_log('reservation.status', $reservation, 'Status → '.$data['status']);

        if ($data['status'] === 'confirmed') {
            $notify->send('booking_confirmed', $reservation);
        }

        return back()->with('success', 'Reservation marked as '.$reservation->statusLabel().'.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        $reference = $reservation->reference;
        audit_log('reservation.deleted', $reservation, 'Deleted '.$reference);
        $reservation->delete();

        return redirect()->route('admin.reservations.index')
            ->with('success', 'Reservation '.$reference.' deleted.');
    }

    public function ical(Reservation $reservation, IcalService $ical): \Illuminate\Http\Response
    {
        return response($ical->singleEvent($reservation), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$reservation->reference.'.ics"',
        ]);
    }

    /**
     * @return array<string,mixed>
     */
    protected function formData(?Reservation $reservation = null): array
    {
        return [
            'reservation' => $reservation ?? new Reservation,
            'guests' => Guest::orderBy('name')->get(),
            'statuses' => config('mis.reservation_statuses'),
            'sources' => config('mis.reservation_sources'),
            'ratePlan' => RatePlan::current(),
        ];
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'guest_id' => ['nullable', 'integer', 'exists:guests,id'],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'guest_phone' => ['nullable', 'string', 'max:60'],
            'source' => ['required', Rule::in(array_keys(config('mis.reservation_sources')))],
            'status' => ['required', Rule::in(array_keys(config('mis.reservation_statuses')))],
            'check_in' => ['required', 'date', 'before:check_out'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'adults' => ['required', 'integer', 'min:1', 'max:20'],
            'children' => ['required', 'integer', 'min:0', 'max:20'],
            'security_deposit' => ['nullable', 'numeric', 'min:0'],
            'promo_code' => ['nullable', 'string', 'max:40'],
            'special_requests' => ['nullable', 'string', 'max:2000'],
            'internal_notes' => ['nullable', 'string', 'max:2000'],
            'send_confirmation' => ['nullable', 'boolean'],
        ]);

        $data['send_confirmation'] = $request->boolean('send_confirmation');
        $data['security_deposit'] = $data['security_deposit'] ?? 0;

        return $data;
    }

    protected function syncGuest(Reservation $reservation): void
    {
        if (! $reservation->guest_id) {
            $guest = Guest::firstOrCreate(
                ['email' => $reservation->guest_email ?: null, 'phone' => $reservation->guest_phone ?: null],
                ['name' => $reservation->guest_name, 'email' => $reservation->guest_email, 'phone' => $reservation->guest_phone],
            );
            $reservation->forceFill(['guest_id' => $guest->id])->save();
        }

        $reservation->guest?->recalcStays();
    }
}
