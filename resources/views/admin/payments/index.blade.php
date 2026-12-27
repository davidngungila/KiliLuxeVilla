@extends('admin.layouts.app')

@section('title', 'Payments')
@section('heading', 'Payments')
@section('subheading', 'Deposits, balances, refunds and settlements')

@section('actions')
    <a href="{{ route('admin.payments.daily') }}" class="btn btn-soft"><x-admin.icon name="chart" class="h-4 w-4" /> Daily report</a>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> Record payment</a>
@endsection

@section('content')
    @php $activeView = request('view', 'payments'); @endphp
    @include('admin.partials.module-tabs')

    @if ($activeView !== 'payments')
        @include('admin.partials.in-progress')
    @else
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search reference or guest…" class="input w-full pl-9">
            </div>
            <select name="method" class="input w-auto">
                <option value="">All methods</option>
                @foreach ($methods as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['method'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="type" class="input w-auto">
                <option value="">All types</option>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($payments->isEmpty())
            <div class="p-6"><x-admin.empty icon="card" title="No payments recorded" text="Adjust your filters or record a new payment.">
                <x-slot:actions><a href="{{ route('admin.payments.create') }}" class="btn btn-green">Record payment</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Paid on</th>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Type</th>
                            <th class="px-5 py-3 font-bold">Method</th>
                            <th class="px-5 py-3 font-bold">Reference</th>
                            <th class="px-5 py-3 text-right font-bold">Amount</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($payments as $payment)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3 text-ink/70">{{ optional($payment->paid_on)->format('j M Y') }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="font-bold text-brand hover:underline">{{ $payment->reservation->guest_name ?? $payment->guest->name ?? '—' }}</a>
                                    @if ($payment->reservation)
                                        <p class="font-mono text-[0.68rem] text-ink/45">{{ $payment->reservation->reference }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $payment->typeLabel() }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $payment->methodLabel() }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/60">{{ $payment->reference ?: '—' }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $payment->isInflow() ? 'text-brand' : 'text-red-600' }}">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.payments.show', $payment) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.payments.receipt', $payment) }}" data-no-loader class="icon-action" title="Download receipt"><x-admin.icon name="download" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $payments->links() }}</div>
        @endif
    </x-admin.card>
    @endif
@endsection
