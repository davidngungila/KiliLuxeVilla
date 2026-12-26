@extends('admin.layouts.app')

@section('title', 'Daily collections')
@section('heading', 'Daily collections')
@section('subheading', 'End-of-day cash-up and reconciliation')

@section('actions')
    <a href="{{ route('admin.payments.index') }}" class="btn btn-soft"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All payments</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <x-admin.field label="Date" name="date" class="w-auto">
                <input type="date" name="date" value="{{ $date->toDateString() }}" class="input w-auto">
            </x-admin.field>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Go</button>
            <a href="{{ route('admin.payments.daily') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Today</a>
        </form>
    </x-admin.card>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.stat label="Received" :value="money($received)" icon="dollar" tone="green" :hint="$date->format('j M Y')" />
        <x-admin.stat label="Refunds" :value="money($refunds)" icon="arrow-left" tone="red" />
        <x-admin.stat label="Net collected" :value="money($net)" icon="wallet" tone="brand" />
        <x-admin.stat label="Outstanding" :value="money($expected)" icon="clock" tone="amber" hint="Open balances" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="By method" :padding="'p-0'">
            @if ($byMethod->isEmpty())
                <div class="p-5"><p class="text-sm text-ink/50">No payments on this date.</p></div>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr><th class="px-5 py-3 font-bold">Method</th><th class="px-5 py-3 text-right font-bold">Count</th><th class="px-5 py-3 text-right font-bold">Total</th></tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($byMethod as $row)
                            <tr>
                                <td class="px-5 py-3 font-bold text-ink">{{ $row['label'] }}</td>
                                <td class="px-5 py-3 text-right text-ink/70">{{ $row['count'] }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $row['total'] < 0 ? 'text-red-600' : 'text-ink' }}">{{ money($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </x-admin.card>

        <x-admin.card title="By type" :padding="'p-0'">
            @if ($byType->isEmpty())
                <div class="p-5"><p class="text-sm text-ink/50">No payments on this date.</p></div>
            @else
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr><th class="px-5 py-3 font-bold">Type</th><th class="px-5 py-3 text-right font-bold">Count</th><th class="px-5 py-3 text-right font-bold">Total</th></tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($byType as $row)
                            <tr>
                                <td class="px-5 py-3 font-bold text-ink">{{ $row['label'] }}</td>
                                <td class="px-5 py-3 text-right text-ink/70">{{ $row['count'] }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $row['total'] < 0 ? 'text-red-600' : 'text-ink' }}">{{ money($row['total']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </x-admin.card>
    </div>

    <x-admin.card class="mt-6" title="Transactions" :padding="'p-0'">
        @if ($payments->isEmpty())
            <div class="p-6"><x-admin.empty icon="card" title="No payments on this date" text="Choose another date or record a new payment." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Type</th>
                            <th class="px-5 py-3 font-bold">Method</th>
                            <th class="px-5 py-3 font-bold">Reference</th>
                            <th class="px-5 py-3 text-right font-bold">Amount</th>
                            <th class="px-5 py-3 text-right font-bold"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($payments as $payment)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3 font-bold text-ink">{{ $payment->reservation->guest_name ?? $payment->guest->name ?? '—' }}</td>
                                <td class="px-5 py-3"><span class="chip">{{ $payment->typeLabel() }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $payment->methodLabel() }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/60">{{ $payment->reference ?: '—' }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $payment->isInflow() ? 'text-brand' : 'text-red-600' }}">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}</td>
                                <td class="px-5 py-3 text-right"><a href="{{ route('admin.payments.show', $payment) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>
@endsection
