<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\Reservation;
use App\Models\Stay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StayController extends Controller
{
    public function index(Request $request): View
    {
        $stays = Stay::with(['reservation', 'guest'])
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w
                    ->whereHas('reservation', fn ($r) => $r->where('reference', 'like', $term)
                        ->orWhere('guest_name', 'like', $term))
                    ->orWhereHas('guest', fn ($g) => $g->where('name', 'like', $term)));
            })
            ->orderByDesc('checked_in_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.stays.index', [
            'stays' => $stays,
            'filters' => $request->only('q'),
        ]);
    }

    public function create(): View
    {
        $reservations = Reservation::with('guest')
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->whereDoesntHave('stay')
            ->orderBy('check_in')
            ->get();

        return view('admin.stays.create', [
            'reservations' => $reservations,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reservation_id' => ['required', 'integer', 'exists:reservations,id'],
            'guest_count' => ['nullable', 'integer', 'min:1'],
            'arrival_time' => ['nullable', 'string', 'max:20'],
            'departure_time' => ['nullable', 'string', 'max:20'],
            'early_check_in' => ['nullable', 'boolean'],
            'late_check_out' => ['nullable', 'boolean'],
            'access_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $reservation = Reservation::findOrFail($data['reservation_id']);

        $checklist = [];
        foreach (Stay::defaultCheckinChecklist() as $key) {
            $checklist[$key] = false;
        }

        $stay = Stay::create([
            'reservation_id' => $reservation->id,
            'guest_id' => $reservation->guest_id,
            'guest_count' => $data['guest_count'] ?? max(1, (int) $reservation->adults + (int) $reservation->children),
            'arrival_time' => $data['arrival_time'] ?? null,
            'departure_time' => $data['departure_time'] ?? null,
            'early_check_in' => $request->boolean('early_check_in'),
            'late_check_out' => $request->boolean('late_check_out'),
            'access_notes' => $data['access_notes'] ?? null,
            'checkin_checklist' => $checklist,
        ]);

        audit_log('stay.created', $stay, 'Check-in started for '.$reservation->reference);

        return redirect()->route('admin.stays.show', $stay)
            ->with('success', 'Check-in started for '.$reservation->reference.'.');
    }

    public function show(Stay $stay): View
    {
        return view('admin.stays.show', [
            'stay' => $stay,
            'reservation' => $stay->reservation,
            'guest' => $stay->guest,
            'checkinKeys' => Stay::defaultCheckinChecklist(),
            'checkoutKeys' => Stay::defaultCheckoutChecklist(),
        ]);
    }

    public function update(Request $request, Stay $stay): RedirectResponse
    {
        $data = $request->validate([
            'guest_count' => ['nullable', 'integer', 'min:1'],
            'arrival_time' => ['nullable', 'string', 'max:20'],
            'departure_time' => ['nullable', 'string', 'max:20'],
            'early_check_in' => ['nullable', 'boolean'],
            'late_check_out' => ['nullable', 'boolean'],
            'key_issued' => ['nullable', 'string', 'max:120'],
            'access_notes' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'deposit_held' => ['nullable', 'numeric', 'min:0'],
            'checkin_checklist' => ['nullable', 'array'],
        ]);

        $stay->guest_count = $data['guest_count'] ?? $stay->guest_count;
        $stay->arrival_time = $data['arrival_time'] ?? null;
        $stay->departure_time = $data['departure_time'] ?? null;
        $stay->early_check_in = $request->boolean('early_check_in');
        $stay->late_check_out = $request->boolean('late_check_out');
        $stay->key_issued = $data['key_issued'] ?? null;
        $stay->access_notes = $data['access_notes'] ?? null;
        $stay->notes = $data['notes'] ?? null;
        $stay->deposit_held = $data['deposit_held'] ?? 0;
        if ($request->has('checkin_checklist')) {
            $stay->checkin_checklist = $this->checklist($request, 'checkin_checklist', Stay::defaultCheckinChecklist());
        }
        $stay->save();

        audit_log('stay.updated', $stay, 'Updated stay details');

        return back()->with('success', 'Stay details updated.');
    }

    public function checkIn(Request $request, Stay $stay): RedirectResponse
    {
        $data = $request->validate([
            'guest_count' => ['nullable', 'integer', 'min:1'],
            'arrival_time' => ['nullable', 'string', 'max:20'],
            'checkin_checklist' => ['nullable', 'array'],
        ]);

        $stay->checked_in_at = now();
        $stay->checked_in_by = $request->user()->id;
        $stay->guest_count = $data['guest_count'] ?? $stay->guest_count;
        $stay->arrival_time = $data['arrival_time'] ?? $stay->arrival_time;
        $stay->checkin_checklist = $this->checklist($request, 'checkin_checklist', Stay::defaultCheckinChecklist());
        $stay->save();

        $reservation = $stay->reservation;
        if ($reservation) {
            $reservation->status = 'checked_in';
            $reservation->save();
            $reservation->logStatus('checked_in', 'Checked in');
        }

        audit_log('stay.checkin', $stay, 'Checked in '.($reservation?->reference ?? ''));

        return redirect()->route('admin.stays.show', $stay)
            ->with('success', 'Guest checked in.');
    }

    public function checkOut(Request $request, Stay $stay): RedirectResponse
    {
        $data = $request->validate([
            'departure_time' => ['nullable', 'string', 'max:20'],
            'late_check_out' => ['nullable', 'boolean'],
            'checkout_checklist' => ['nullable', 'array'],
            'damage_notes' => ['nullable', 'string', 'max:2000'],
            'damage_charge' => ['nullable', 'numeric', 'min:0'],
            'deposit_returned' => ['nullable', 'numeric', 'min:0'],
            'checkout_photos' => ['nullable', 'array'],
            'checkout_photos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $photos = $stay->checkout_photos ?? [];
        if ($request->hasFile('checkout_photos')) {
            foreach ($request->file('checkout_photos') as $file) {
                $photos[] = $file->store('stay-photos', 'public');
            }
        }

        $stay->checked_out_at = now();
        $stay->checked_out_by = $request->user()->id;
        $stay->departure_time = $data['departure_time'] ?? $stay->departure_time;
        $stay->late_check_out = $request->boolean('late_check_out');
        $stay->checkout_checklist = $this->checklist($request, 'checkout_checklist', Stay::defaultCheckoutChecklist());
        $stay->damage_notes = $data['damage_notes'] ?? null;
        $stay->damage_charge = $data['damage_charge'] ?? 0;
        $stay->deposit_returned = $data['deposit_returned'] ?? 0;
        $stay->checkout_photos = $photos;
        $stay->housekeeping_status = 'dirty';
        $stay->save();

        $reservation = $stay->reservation;
        if ($reservation) {
            $reservation->status = 'checked_out';
            $reservation->save();
            $reservation->logStatus('checked_out', 'Checked out');

            HousekeepingTask::create([
                'reservation_id' => $stay->reservation_id,
                'stay_id' => $stay->id,
                'title' => 'Departure clean · '.$reservation->reference,
                'type' => 'cleaning',
                'location' => 'Whole villa',
                'status' => 'dirty',
                'priority' => 'high',
                'due_date' => today(),
                'created_by' => $request->user()->id,
                'checklist' => HousekeepingTask::defaultChecklist(),
            ]);
        }

        audit_log('stay.checkout', $stay, 'Checked out '.($reservation?->reference ?? ''));

        return redirect()->route('admin.stays.show', $stay)
            ->with('success', 'Guest checked out.');
    }

    /**
     * Normalise a checklist submission to the default keys => boolean.
     *
     * @param  array<int,string>  $keys
     * @return array<string,bool>
     */
    protected function checklist(Request $request, string $field, array $keys): array
    {
        $submitted = $request->input($field, []);

        return collect($keys)
            ->mapWithKeys(fn ($key) => [$key => (bool) ($submitted[$key] ?? false)])
            ->all();
    }
}
