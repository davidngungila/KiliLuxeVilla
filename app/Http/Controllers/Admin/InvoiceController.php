<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $invoices = Invoice::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('number', 'like', $term)
                    ->orWhere('guest_name', 'like', $term));
            })
            ->orderByDesc('issue_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.invoices.index', [
            'invoices' => $invoices,
            'filters' => $request->only('type', 'status', 'q'),
        ]);
    }

    public function create(Request $request): View
    {
        $invoice = new Invoice([
            'type' => 'invoice',
            'issue_date' => now()->toDateString(),
            'currency' => setting('currency', 'USD'),
        ]);

        if ($reservation = $this->queryReservation($request)) {
            $invoice->fill([
                'reservation_id' => $reservation->getKey(),
                'guest_id' => $reservation->guest_id,
                'guest_name' => $reservation->guest_name,
                'guest_email' => $reservation->guest_email,
                'guest_phone' => $reservation->guest_phone,
                'currency' => $reservation->currency ?: $invoice->currency,
            ]);
        }

        return view('admin.invoices.form', [
            'invoice' => $invoice,
            'reservations' => Reservation::orderByDesc('check_in')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $items = $this->collectItems($request);

        $invoice = new Invoice;
        $this->hydrate($invoice, $data, $items);
        $invoice->number = Invoice::nextNumber($data['type']);
        $invoice->status = 'unpaid';
        $invoice->amount_paid = 0;
        $invoice->balance = $invoice->total;
        $invoice->created_by = $request->user()->id;
        $invoice->save();

        foreach ($items as $item) {
            $invoice->items()->create($item);
        }

        audit_log('invoice.created', $invoice, 'Created '.$invoice->number);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice '.$invoice->number.' created.');
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['items', 'payments', 'reservation', 'guest']);

        return view('admin.invoices.show', ['invoice' => $invoice]);
    }

    public function edit(Invoice $invoice): View
    {
        $invoice->load('items');

        return view('admin.invoices.form', [
            'invoice' => $invoice,
            'reservations' => Reservation::orderByDesc('check_in')->get(),
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $data = $this->validated($request);
        $items = $this->collectItems($request);

        $this->hydrate($invoice, $data, $items);
        $invoice->save();

        $invoice->items()->delete();
        foreach ($items as $item) {
            $invoice->items()->create($item);
        }

        $invoice->recalc();

        audit_log('invoice.updated', $invoice, 'Updated '.$invoice->number);

        return redirect()->route('admin.invoices.show', $invoice)
            ->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $number = $invoice->number;
        audit_log('invoice.deleted', $invoice, 'Deleted '.$number);

        $invoice->items()->delete();
        $invoice->delete();

        return redirect()->route('admin.invoices.index')
            ->with('success', 'Invoice '.$number.' deleted.');
    }

    public function pdf(Invoice $invoice): \Illuminate\Http\Response
    {
        $invoice->load('items');

        return Pdf::loadView('admin.invoices.pdf', ['invoice' => $invoice])
            ->setOption('isPhpEnabled', true)
            ->download($invoice->number.'.pdf');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'reservation_id' => ['nullable', 'integer', 'exists:reservations,id'],
            'type' => ['required', Rule::in(['invoice', 'receipt'])],
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'guest_phone' => ['nullable', 'string', 'max:60'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'currency' => ['nullable', 'string', 'max:8'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'array'],
            'description.*' => ['nullable', 'string', 'max:255'],
            'quantity' => ['nullable', 'array'],
            'quantity.*' => ['nullable', 'numeric'],
            'unit_price' => ['nullable', 'array'],
            'unit_price.*' => ['nullable', 'numeric'],
        ]);

        $data['currency'] = $data['currency'] ?? setting('currency', 'USD');

        return $data;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    protected function collectItems(Request $request): array
    {
        $descriptions = (array) $request->input('description', []);
        $quantities = (array) $request->input('quantity', []);
        $prices = (array) $request->input('unit_price', []);

        $items = [];
        foreach ($descriptions as $index => $description) {
            $description = trim((string) $description);
            if ($description === '') {
                continue;
            }

            $quantity = (float) ($quantities[$index] ?? 0);
            $unitPrice = (float) ($prices[$index] ?? 0);

            $items[] = [
                'description' => $description,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'amount' => round($quantity * $unitPrice, 2),
            ];
        }

        return $items;
    }

    /**
     * @param  array<string,mixed>  $data
     * @param  array<int,array<string,mixed>>  $items
     */
    protected function hydrate(Invoice $invoice, array $data, array $items): void
    {
        $subtotal = round((float) array_sum(array_column($items, 'amount')), 2);
        $discount = (float) ($data['discount'] ?? 0);
        $tax = (float) ($data['tax'] ?? 0);

        $reservation = ($data['reservation_id'] ?? null) ? Reservation::find($data['reservation_id']) : null;

        $invoice->fill([
            'reservation_id' => $reservation?->getKey(),
            'guest_id' => $reservation?->guest_id,
            'guest_name' => $data['guest_name'],
            'guest_email' => $data['guest_email'] ?? null,
            'guest_phone' => $data['guest_phone'] ?? null,
            'issue_date' => $data['issue_date'],
            'due_date' => $data['due_date'] ?? null,
            'currency' => $data['currency'],
            'notes' => $data['notes'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => round($subtotal - $discount + $tax, 2),
        ]);
    }

    protected function queryReservation(Request $request): ?Reservation
    {
        $value = $request->query('reservation');

        if (! $value) {
            return null;
        }

        $id = decrypt_id((string) $value) ?? (ctype_digit((string) $value) ? (string) $value : null);

        return $id ? Reservation::find($id) : null;
    }
}
