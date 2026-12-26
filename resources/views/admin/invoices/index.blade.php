@extends('admin.layouts.app')

@section('title', 'Invoices & receipts')
@section('heading', 'Invoices &amp; receipts')
@section('subheading', 'Billing documents issued to guests')

@section('actions')
    <a href="{{ route('admin.invoices.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New invoice</a>
@endsection

@section('content')
    @php
        $statuses = [
            'draft' => 'Draft',
            'unpaid' => 'Unpaid',
            'partial' => 'Partially paid',
            'paid' => 'Paid',
            'refunded' => 'Refunded',
            'cancelled' => 'Cancelled',
        ];
    @endphp

    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search number or guest…" class="input w-full pl-9">
            </div>
            <select name="type" class="input w-auto">
                <option value="">All types</option>
                <option value="invoice" @selected(($filters['type'] ?? '') === 'invoice')>Invoice</option>
                <option value="receipt" @selected(($filters['type'] ?? '') === 'receipt')>Receipt</option>
            </select>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.invoices.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($invoices->isEmpty())
            <div class="p-6"><x-admin.empty icon="receipt" title="No invoices found" text="Adjust your filters or create a new invoice.">
                <x-slot:actions><a href="{{ route('admin.invoices.create') }}" class="btn btn-green">New invoice</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Number</th>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Type</th>
                            <th class="px-5 py-3 font-bold">Issued</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Total</th>
                            <th class="px-5 py-3 text-right font-bold">Balance</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($invoices as $invoice)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.invoices.show', $invoice) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $invoice->number }}</a>
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $invoice->guest_name }}</p>
                                    <p class="text-xs text-ink/45">{{ $invoice->guest_email ?: $invoice->guest_phone }}</p>
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ ucfirst($invoice->type) }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $invoice->issue_date->format('j M Y') }}</td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$invoice->statusTone()">{{ $invoice->statusLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($invoice->total, $invoice->currency) }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ (float) $invoice->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($invoice->balance, $invoice->currency) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.invoices.edit', $invoice) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.invoices.pdf', $invoice) }}" data-no-loader class="icon-action" title="Download PDF"><x-admin.icon name="download" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $invoices->links() }}</div>
        @endif
    </x-admin.card>
@endsection
