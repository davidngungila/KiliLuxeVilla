@extends('admin.layouts.app')

@section('title', 'Payment #'.$payment->getKey())
@section('heading', $payment->typeLabel().' · '.money($payment->amount, $payment->currency))
@section('subheading', optional($payment->paid_on)->format('D, j M Y').' · '.$payment->methodLabel())

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Payment details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Amount</p>
                        <p class="mt-1 font-display text-2xl font-bold {{ $payment->isInflow() ? 'text-brand' : 'text-red-600' }}">
                            {{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Type</p>
                        <p class="mt-1"><span class="chip">{{ $payment->typeLabel() }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Method</p>
                        <p class="mt-1 font-bold text-ink">{{ $payment->methodLabel() }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Paid on</p>
                        <p class="mt-1 font-bold text-ink">{{ optional($payment->paid_on)->format('D, j M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Reference</p>
                        <p class="mt-1 font-mono text-sm font-bold text-ink">{{ $payment->reference ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Recorded by</p>
                        <p class="mt-1 font-bold text-ink">{{ $payment->recorder->name ?? '—' }}</p>
                    </div>
                </div>
                @if ($payment->notes)
                    <p class="mt-4 rounded-xl bg-sand px-3 py-2 text-sm text-ink/70">{{ $payment->notes }}</p>
                @endif
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.payments.receipt', $payment) }}" data-no-loader class="btn btn-green"><x-admin.icon name="download" class="h-4 w-4" /> Download receipt</a>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All payments</a>
                </div>
            </x-admin.card>

            @if ($payment->reservation)
                <x-admin.card title="Reservation">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <a href="{{ route('admin.reservations.show', $payment->reservation) }}" class="font-mono text-sm font-bold text-brand hover:underline">{{ $payment->reservation->reference }}</a>
                            <p class="text-sm font-bold text-ink">{{ $payment->reservation->guest_name }}</p>
                            <p class="text-xs text-ink/50">
                                {{ optional($payment->reservation->check_in)->format('j M Y') }} → {{ optional($payment->reservation->check_out)->format('j M Y') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Balance</p>
                            <p class="font-display text-lg font-bold {{ (float) $payment->reservation->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($payment->reservation->balance, $payment->reservation->currency) }}</p>
                        </div>
                    </div>
                </x-admin.card>
            @endif
        </div>

        <div class="space-y-6">
            <x-admin.card title="Invoice">
                @if ($payment->invoice)
                    <a href="{{ route('admin.invoices.show', $payment->invoice) }}" class="font-mono text-sm font-bold text-brand hover:underline">{{ $payment->invoice->number }}</a>
                    <p class="mt-1 text-sm text-ink/60">{{ $payment->invoice->guest_name }}</p>
                    <dl class="mt-3 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Total</dt><dd class="font-bold">{{ money($payment->invoice->total, $payment->invoice->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Paid</dt><dd class="font-bold text-brand">{{ money($payment->invoice->amount_paid, $payment->invoice->currency) }}</dd></div>
                        <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Balance</dt><dd class="font-bold {{ (float) $payment->invoice->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($payment->invoice->balance, $payment->invoice->currency) }}</dd></div>
                    </dl>
                @else
                    <p class="text-sm text-ink/50">This payment is not linked to an invoice.</p>
                @endif
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.payments.destroy', $payment) }}" onsubmit="return confirm('Delete this payment? Linked balances will be recalculated.')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete payment</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
