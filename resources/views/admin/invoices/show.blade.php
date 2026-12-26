@extends('admin.layouts.app')

@section('title', $invoice->number)
@section('heading', $invoice->number)
@section('subheading', $invoice->guest_name.' · '.optional($invoice->issue_date)->format('j M Y'))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card :padding="'p-0'">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-black/5 px-5 py-4">
                    <div class="flex items-center gap-3">
                        <x-admin.badge :tone="$invoice->statusTone()">{{ $invoice->statusLabel() }}</x-admin.badge>
                        <span class="chip">{{ ucfirst($invoice->type) }}</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                        <a href="{{ route('admin.invoices.pdf', $invoice) }}" data-no-loader class="btn btn-green"><x-admin.icon name="download" class="h-4 w-4" /> PDF</a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                            <tr>
                                <th class="px-5 py-3 font-bold">Description</th>
                                <th class="px-5 py-3 text-right font-bold">Qty</th>
                                <th class="px-5 py-3 text-right font-bold">Unit price</th>
                                <th class="px-5 py-3 text-right font-bold">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @forelse ($invoice->items as $item)
                                <tr>
                                    <td class="px-5 py-3 text-ink">{{ $item->description }}</td>
                                    <td class="px-5 py-3 text-right text-ink/70">{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-xs text-ink/70">{{ money($item->unit_price, $invoice->currency) }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($item->amount, $invoice->currency) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-center text-sm text-ink/50">No line items.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-black/5 px-5 py-4">
                    <dl class="ml-auto max-w-xs space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Subtotal</dt><dd class="font-bold">{{ money($invoice->subtotal, $invoice->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Discount</dt><dd class="font-bold">−{{ money($invoice->discount, $invoice->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Tax</dt><dd class="font-bold">{{ money($invoice->tax, $invoice->currency) }}</dd></div>
                        <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-display font-bold">Total</dt><dd class="font-display font-bold">{{ money($invoice->total, $invoice->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Paid</dt><dd class="font-bold text-brand">{{ money($invoice->amount_paid, $invoice->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="font-bold">Balance</dt><dd class="font-bold {{ (float) $invoice->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($invoice->balance, $invoice->currency) }}</dd></div>
                    </dl>
                </div>
            </x-admin.card>

            <x-admin.card title="Payments" :padding="'p-0'">
                @if ($invoice->payments->isEmpty())
                    <div class="p-6"><x-admin.empty icon="card" title="No payments yet" text="Record a payment to settle this document.">
                        <x-slot:actions><a href="{{ route('admin.payments.create', ['invoice' => encrypt_id($invoice->getKey())]) }}" class="btn btn-green">Record payment</a></x-slot:actions>
                    </x-admin.empty></div>
                @else
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                            <tr>
                                <th class="px-5 py-3 font-bold">Date</th>
                                <th class="px-5 py-3 font-bold">Type</th>
                                <th class="px-5 py-3 font-bold">Method</th>
                                <th class="px-5 py-3 font-bold">Reference</th>
                                <th class="px-5 py-3 text-right font-bold">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @foreach ($invoice->payments as $payment)
                                <tr class="transition hover:bg-sand/60">
                                    <td class="px-5 py-3 text-ink/70">{{ optional($payment->paid_on)->format('j M Y') }}</td>
                                    <td class="px-5 py-3"><a href="{{ route('admin.payments.show', $payment) }}" class="font-bold text-brand hover:underline">{{ $payment->typeLabel() }}</a></td>
                                    <td class="px-5 py-3 text-ink/70">{{ $payment->methodLabel() }}</td>
                                    <td class="px-5 py-3 font-mono text-xs text-ink/60">{{ $payment->reference ?: '—' }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $payment->isInflow() ? 'text-brand' : 'text-red-600' }}">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="border-t border-black/5 px-5 py-3">
                        <a href="{{ route('admin.payments.create', ['invoice' => encrypt_id($invoice->getKey())]) }}" class="btn btn-outline"><x-admin.icon name="plus" class="h-4 w-4" /> Record payment</a>
                    </div>
                @endif
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Billed to">
                <p class="font-bold text-ink">{{ $invoice->guest_name }}</p>
                @if ($invoice->guest_email)<p class="text-sm text-ink/60">{{ $invoice->guest_email }}</p>@endif
                @if ($invoice->guest_phone)<p class="text-sm text-ink/60">{{ $invoice->guest_phone }}</p>@endif
                @if ($invoice->guest)
                    <a href="{{ route('admin.guests.show', $invoice->guest) }}" class="mt-2 inline-flex items-center gap-1 text-xs font-bold text-brand hover:underline"><x-admin.icon name="users" class="h-4 w-4" /> Guest profile</a>
                @endif
            </x-admin.card>

            <x-admin.card title="Document">
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-ink/55">Number</dt><dd class="font-mono text-xs font-bold">{{ $invoice->number }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-ink/55">Type</dt><dd class="font-bold">{{ ucfirst($invoice->type) }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-ink/55">Issued</dt><dd class="font-bold">{{ optional($invoice->issue_date)->format('j M Y') }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-ink/55">Due</dt><dd class="font-bold">{{ $invoice->due_date ? $invoice->due_date->format('j M Y') : '—' }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-ink/55">Currency</dt><dd class="font-bold">{{ $invoice->currency }}</dd></div>
                </dl>
            </x-admin.card>

            @if ($invoice->reservation)
                <x-admin.card title="Reservation">
                    <a href="{{ route('admin.reservations.show', $invoice->reservation) }}" class="font-mono text-sm font-bold text-brand hover:underline">{{ $invoice->reservation->reference }}</a>
                    <p class="mt-1 text-xs text-ink/50">{{ optional($invoice->reservation->check_in)->format('j M Y') }} → {{ optional($invoice->reservation->check_out)->format('j M Y') }}</p>
                </x-admin.card>
            @endif

            @if ($invoice->notes)
                <x-admin.card title="Notes">
                    <p class="rounded-xl bg-sand px-3 py-2 text-sm text-ink/70">{{ $invoice->notes }}</p>
                </x-admin.card>
            @endif

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this document?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
