@extends('admin.layouts.app')

@section('title', 'Reservation '.$reservation->reference)
@section('heading', 'Reservation '.$reservation->reference)
@section('subheading', $reservation->guest_name.' · '.$reservation->sourceLabel())

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Booking summary">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Stay</p>
                        <p class="mt-1 font-bold text-ink">{{ $reservation->check_in->format('D, j M Y') }} → {{ $reservation->check_out->format('D, j M Y') }}</p>
                        <p class="text-sm text-ink/55">{{ $reservation->nights }} nights · {{ $reservation->adults }} adults · {{ $reservation->children }} children</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Status</p>
                        <p class="mt-1"><x-admin.badge :tone="$reservation->statusTone()">{{ $reservation->statusLabel() }}</x-admin.badge></p>
                        @if ($reservation->confirmed_at)
                            <p class="mt-1 text-xs text-ink/45">Confirmed {{ $reservation->confirmed_at->format('j M Y H:i') }}</p>
                        @endif
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Contact</p>
                        <p class="mt-1 font-bold text-ink">{{ $reservation->guest_email ?: '—' }}</p>
                        <p class="text-sm text-ink/55">{{ $reservation->guest_phone ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Source</p>
                        <p class="mt-1"><span class="chip">{{ $reservation->sourceLabel() }}</span></p>
                        @if ($reservation->promo_code)
                            <p class="mt-1 text-xs text-ink/45">Promo: <span class="font-mono font-bold">{{ $reservation->promo_code }}</span></p>
                        @endif
                    </div>
                </div>

                @if ($reservation->special_requests || $reservation->internal_notes)
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @if ($reservation->special_requests)
                            <div class="rounded-xl bg-sand p-3">
                                <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Special requests</p>
                                <p class="mt-1 text-sm text-ink/70">{{ $reservation->special_requests }}</p>
                            </div>
                        @endif
                        @if ($reservation->internal_notes)
                            <div class="rounded-xl bg-amber-50 p-3">
                                <p class="text-xs font-bold uppercase tracking-wide text-amber-700/70">Internal notes</p>
                                <p class="mt-1 text-sm text-amber-900/80">{{ $reservation->internal_notes }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.reservations.edit', $reservation) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                    <a href="{{ route('admin.reservations.ical', $reservation) }}" data-no-loader class="btn btn-outline"><x-admin.icon name="download" class="h-4 w-4" /> iCal</a>
                    @if ($reservation->stay)
                        <a href="{{ route('admin.stays.show', $reservation->stay) }}" class="btn btn-gold"><x-admin.icon name="key" class="h-4 w-4" /> Check-in / out</a>
                    @else
                        <form method="POST" action="{{ route('admin.stays.store') }}">
                            @csrf
                            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                            <button class="btn btn-gold"><x-admin.icon name="key" class="h-4 w-4" /> Start check-in</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.invoices.create', ['reservation' => $reservation->getRouteKey()]) }}" class="btn btn-outline"><x-admin.icon name="receipt" class="h-4 w-4" /> New invoice</a>
                    <a href="{{ route('admin.payments.create', ['reservation' => $reservation->getRouteKey()]) }}" class="btn btn-green"><x-admin.icon name="card" class="h-4 w-4" /> Record payment</a>
                </div>
            </x-admin.card>

            {{-- Payments --}}
            <x-admin.card title="Payments" :subtitle="$reservation->payments->count() . ' recorded'">
                @forelse ($reservation->payments as $payment)
                    <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                        <div>
                            <p class="text-sm font-bold text-ink">{{ $payment->typeLabel() }} · {{ $payment->methodLabel() }}</p>
                            <p class="text-xs text-ink/45">{{ $payment->paid_on->format('j M Y') }}{{ $payment->reference ? ' · '.$payment->reference : '' }}</p>
                        </div>
                        <span class="font-mono text-sm font-bold {{ $payment->isInflow() ? 'text-brand' : 'text-red-600' }}">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount) }}</span>
                    </div>
                @empty
                    <x-admin.empty icon="card" title="No payments yet" />
                @endforelse
            </x-admin.card>

            {{-- Invoices --}}
            <x-admin.card title="Invoices &amp; receipts">
                @forelse ($reservation->invoices as $invoice)
                    <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                        <div>
                            <a href="{{ route('admin.invoices.show', $invoice) }}" class="font-mono text-sm font-bold text-brand hover:underline">{{ $invoice->number }}</a>
                            <p class="text-xs text-ink/45">{{ $invoice->issue_date->format('j M Y') }} · {{ $invoice->type }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <x-admin.badge :tone="$invoice->statusTone()">{{ $invoice->statusLabel() }}</x-admin.badge>
                            <span class="font-mono text-sm font-bold text-ink">{{ money($invoice->total) }}</span>
                        </div>
                    </div>
                @empty
                    <x-admin.empty icon="receipt" title="No invoices yet" />
                @endforelse
            </x-admin.card>

            {{-- Status history --}}
            <x-admin.card title="History">
                <ol class="relative space-y-4 border-l border-black/10 pl-5">
                    @foreach ($reservation->statusHistory as $entry)
                        <li class="relative">
                            <span class="absolute -left-[1.65rem] top-1 h-2.5 w-2.5 rounded-full bg-brand"></span>
                            <p class="text-sm font-bold text-ink">{{ $entry->statusLabel() }}</p>
                            <p class="text-xs text-ink/45">{{ $entry->created_at->format('j M Y H:i') }}{{ $entry->user ? ' · '.$entry->user->name : '' }}{{ $entry->note ? ' · '.$entry->note : '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Financials">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Subtotal</dt><dd class="font-bold">{{ money($reservation->subtotal, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Extras</dt><dd class="font-bold">{{ money($reservation->extras_total, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Discount</dt><dd class="font-bold">−{{ money($reservation->discount, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Tax</dt><dd class="font-bold">{{ money($reservation->tax, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Total</dt><dd class="font-display font-bold">{{ money($reservation->total, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between"><dt class="font-bold">Paid</dt><dd class="font-bold text-brand">{{ money($reservation->paid, $reservation->currency) }}</dd></div>
                    <div class="flex justify-between"><dt class="font-bold">Balance</dt><dd class="font-bold {{ (float) $reservation->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($reservation->balance, $reservation->currency) }}</dd></div>
                    @if ((float) $reservation->security_deposit > 0)
                        <div class="flex justify-between border-t border-black/5 pt-2"><dt class="text-ink/55">Security deposit</dt><dd class="font-bold">{{ money($reservation->security_deposit, $reservation->currency) }}</dd></div>
                    @endif
                </dl>
            </x-admin.card>

            <x-admin.card title="Update status">
                <form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="space-y-3">
                    @csrf
                    <select name="status" class="input w-full">
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected($reservation->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <textarea name="note" rows="2" class="input w-full" placeholder="Optional note for the history log"></textarea>
                    <button class="btn btn-green w-full"><x-admin.icon name="sync" class="h-4 w-4" /> Save status</button>
                </form>
            </x-admin.card>

            @if ($reservation->guest)
                <x-admin.card title="Guest profile">
                    <a href="{{ route('admin.guests.show', $reservation->guest) }}" class="flex items-center gap-3">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-brand/10 font-display font-bold text-brand">{{ strtoupper(substr($reservation->guest->name, 0, 1)) }}</span>
                        <span>
                            <span class="block font-bold text-ink">{{ $reservation->guest->name }}</span>
                            <span class="block text-xs text-ink/50">{{ $reservation->guest->total_stays }} stay(s){{ $reservation->guest->isRepeat() ? ' · repeat guest' : '' }}</span>
                        </span>
                    </a>
                    @if ($reservation->guest->blacklisted)
                        <p class="mt-3 rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700">⚠ Blacklisted — {{ $reservation->guest->caution_note }}</p>
                    @endif
                </x-admin.card>
            @endif

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('Delete this reservation permanently?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete reservation</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
