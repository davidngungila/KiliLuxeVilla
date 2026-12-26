<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentReminder;
use App\Models\Reservation;
use App\Services\Mis\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $payments = Payment::with(['reservation', 'invoice'])
            ->when($request->filled('method'), fn ($q) => $q->where('method', $request->string('method')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $term)
                    ->orWhereHas('reservation', fn ($r) => $r->where('guest_name', 'like', $term))
                    ->orWhereHas('guest', fn ($g) => $g->where('name', 'like', $term)));
            })
            ->orderByDesc('paid_on')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'methods' => config('mis.payment_methods'),
            'types' => config('mis.payment_types'),
            'filters' => $request->only('method', 'type', 'q'),
        ]);
    }

    public function create(Request $request): View
    {
        $payment = new Payment([
            'type' => 'deposit',
            'method' => 'mobile_money',
            'paid_on' => now()->toDateString(),
            'currency' => setting('currency', 'USD'),
        ]);

        if ($reservation = $this->queryReservation($request)) {
            $payment->fill([
                'reservation_id' => $reservation->getKey(),
                'guest_id' => $reservation->guest_id,
                'currency' => $reservation->currency ?: $payment->currency,
            ]);
        }

        if ($invoice = $this->queryInvoice($request)) {
            $payment->invoice_id = $invoice->getKey();
            $payment->reservation_id = $payment->reservation_id ?: $invoice->reservation_id;
            $payment->currency = $invoice->currency ?: $payment->currency;
        }

        return view('admin.payments.create', [
            'payment' => $payment,
            'reservations' => Reservation::orderByDesc('check_in')->get(),
            'invoices' => Invoice::orderByDesc('issue_date')->get(),
            'methods' => config('mis.payment_methods'),
            'types' => config('mis.payment_types'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reservation_id' => ['nullable', 'integer', 'exists:reservations,id'],
            'invoice_id' => ['nullable', 'integer', 'exists:invoices,id'],
            'type' => ['required', Rule::in(array_keys(config('mis.payment_types')))],
            'method' => ['required', Rule::in(array_keys(config('mis.payment_methods')))],
            'amount' => ['required', 'numeric'],
            'currency' => ['nullable', 'string', 'max:8'],
            'reference' => ['nullable', 'string', 'max:255'],
            'paid_on' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $reservation = ($data['reservation_id'] ?? null) ? Reservation::find($data['reservation_id']) : null;
        $invoice = ($data['invoice_id'] ?? null) ? Invoice::find($data['invoice_id']) : null;

        $payment = Payment::create([
            'reservation_id' => $reservation?->getKey() ?? $invoice?->reservation_id,
            'invoice_id' => $invoice?->getKey(),
            'guest_id' => $reservation?->guest_id ?? $invoice?->guest_id,
            'type' => $data['type'],
            'method' => $data['method'],
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? setting('currency', 'USD'),
            'reference' => $data['reference'] ?? null,
            'paid_on' => $data['paid_on'],
            'notes' => $data['notes'] ?? null,
            'recorded_by' => $request->user()->id,
        ]);

        if ($invoice) {
            $invoice->recalc();
        }

        $reservation = $reservation ?? $invoice?->reservation;
        if ($reservation) {
            $reservation->recalc();
            $reservation->save();
        }

        audit_log('payment.recorded', $payment, 'Recorded '.$payment->typeLabel().' of '.money($payment->amount, $payment->currency));

        return redirect()->route('admin.payments.show', $payment)->with('success', 'Payment recorded.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['reservation', 'invoice', 'guest']);

        return view('admin.payments.show', ['payment' => $payment]);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $reference = $payment->reference ?: '#'.$payment->getKey();
        $reservation = $payment->reservation;
        $invoice = $payment->invoice;

        audit_log('payment.deleted', $payment, 'Deleted payment '.$reference);
        $payment->delete();

        if ($invoice) {
            $invoice->recalc();
        }

        if ($reservation) {
            $reservation->recalc();
            $reservation->save();
        }

        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted.');
    }

    public function daily(Request $request): View
    {
        $date = $request->date('date') ?? CarbonImmutable::today();

        $payments = Payment::with(['reservation', 'invoice'])
            ->whereDate('paid_on', $date->toDateString())
            ->orderBy('id')
            ->get();

        $signed = fn ($group) => round($group->sum(
            fn (Payment $p) => $p->isInflow() ? (float) $p->amount : -(float) $p->amount
        ), 2);

        $byMethod = $payments->groupBy('method')->map(fn ($group, $key) => [
            'label' => config('mis.payment_methods.'.$key, ucfirst((string) $key)),
            'count' => $group->count(),
            'total' => $signed($group),
        ]);

        $byType = $payments->groupBy('type')->map(fn ($group, $key) => [
            'label' => config('mis.payment_types.'.$key, ucfirst((string) $key)),
            'count' => $group->count(),
            'total' => $signed($group),
        ]);

        $received = round((float) $payments->filter(fn (Payment $p) => $p->isInflow())->sum('amount'), 2);
        $refunds = round((float) $payments->reject(fn (Payment $p) => $p->isInflow())->sum('amount'), 2);

        return view('admin.payments.daily', [
            'date' => $date,
            'payments' => $payments,
            'byMethod' => $byMethod,
            'byType' => $byType,
            'received' => $received,
            'refunds' => $refunds,
            'net' => round($received - $refunds, 2),
            'expected' => round((float) Reservation::active()->sum('balance'), 2),
        ]);
    }

    public function receipt(Payment $payment): \Illuminate\Http\Response
    {
        $payment->load(['reservation', 'invoice']);

        return Pdf::loadView('admin.payments.receipt', ['payment' => $payment])
            ->setOption('isPhpEnabled', true)
            ->download('receipt-'.$payment->getKey().'.pdf');
    }

    public function remind(Request $request, Reservation $reservation): RedirectResponse
    {
        $message = 'Payment reminder for '.$reservation->reference
            .' — outstanding balance '.money($reservation->balance, $reservation->currency).'.';

        PaymentReminder::create([
            'reservation_id' => $reservation->getKey(),
            'channel' => 'email',
            'status' => 'sent',
            'message' => $message,
            'sent_at' => now(),
        ]);

        app(NotificationService::class)->send('payment_reminder', $reservation);

        audit_log('payment.reminder', $reservation, 'Payment reminder sent for '.$reservation->reference);

        return back()->with('success', 'Payment reminder sent.');
    }

    protected function queryReservation(Request $request): ?Reservation
    {
        $id = $this->resolveId($request->query('reservation'));

        return $id ? Reservation::find($id) : null;
    }

    protected function queryInvoice(Request $request): ?Invoice
    {
        $id = $this->resolveId($request->query('invoice'));

        return $id ? Invoice::find($id) : null;
    }

    protected function resolveId(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        return decrypt_id($value) ?? (ctype_digit($value) ? $value : null);
    }
}
