<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Reservation;
use App\Services\Mis\PricingService;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $enquiries = Enquiry::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term));
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.enquiries.index', [
            'enquiries' => $enquiries,
            'types' => ['booking' => 'Booking', 'contact' => 'Contact', 'newsletter' => 'Newsletter'],
            'statuses' => $this->statuses(),
            'filters' => $request->only('type', 'status', 'q'),
        ]);
    }

    public function show(Enquiry $enquiry): View
    {
        return view('admin.enquiries.show', [
            'enquiry' => $enquiry,
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['nullable', 'string', 'max:30'],
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:60'],
            'country' => ['nullable', 'string', 'max:120'],
            'guest_type' => ['nullable', 'string', 'max:60'],
            'check_in' => ['nullable', 'date'],
            'check_out' => ['nullable', 'date'],
            'adults' => ['nullable', 'integer', 'min:0'],
            'children' => ['nullable', 'integer', 'min:0'],
            'message' => ['nullable', 'string', 'max:5000'],
            'newsletter' => ['nullable', 'boolean'],
            'status' => ['nullable', 'string', 'max:30'],
        ]);

        $data['newsletter'] = $request->boolean('newsletter');

        $enquiry->fill($data);
        $enquiry->save();

        audit_log('enquiry.updated', $enquiry, 'Updated enquiry from '.($enquiry->name ?? $enquiry->email));

        return redirect()->route('admin.enquiries.show', $enquiry)
            ->with('success', 'Enquiry updated.');
    }

    public function convert(Request $request, Enquiry $enquiry, PricingService $pricing): RedirectResponse
    {
        $checkIn = $enquiry->check_in ?? CarbonImmutable::today();
        $checkOut = $enquiry->check_out ?? $checkIn->addDay();

        $adults = (int) ($enquiry->adults ?: 2);
        $children = (int) ($enquiry->children ?: 0);

        $quote = $pricing->quote($checkIn, $checkOut, $adults, $children);

        $reservation = new Reservation([
            'guest_name' => $enquiry->name,
            'guest_email' => $enquiry->email,
            'guest_phone' => $enquiry->phone,
            'source' => $enquiry->type === 'booking' ? 'website' : 'website',
            'status' => 'pending',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'adults' => $adults,
            'children' => $children,
            'enquiry_id' => $enquiry->id,
        ]);
        $reservation->reference = Reservation::nextReference();
        $reservation->applyQuote($quote);
        $reservation->currency = $quote['currency'];
        $reservation->created_by = $request->user()->id;
        $reservation->save();

        $reservation->logStatus('pending', 'Converted from website enquiry');

        $enquiry->status = 'converted';
        $enquiry->save();

        audit_log('enquiry.converted', $enquiry, 'Converted to reservation '.$reservation->reference);

        return redirect()->route('admin.reservations.edit', $reservation)
            ->with('success', 'Enquiry converted to reservation '.$reservation->reference.'.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        audit_log('enquiry.deleted', $enquiry, 'Deleted enquiry from '.($enquiry->name ?? $enquiry->email));
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted.');
    }

    /**
     * @return array<string,string>
     */
    protected function statuses(): array
    {
        return [
            'new' => 'New',
            'read' => 'Read',
            'replied' => 'Replied',
            'converted' => 'Converted',
            'archived' => 'Archived',
        ];
    }
}
