@extends('admin.layouts.app')

@section('title', 'Expenses')
@section('heading', 'Expenses &amp; accounting')
@section('subheading', 'Operating costs, income vs expenses &amp; budgets')

@section('actions')
    <a href="{{ route('admin.expenses.export', request()->query()) }}" data-no-loader class="btn btn-soft"><x-admin.icon name="download" class="h-4 w-4" /> Export CSV</a>
    <a href="{{ route('admin.expenses.pdf', request()->query()) }}" data-no-loader class="btn btn-soft"><x-admin.icon name="download" class="h-4 w-4" /> Export PDF</a>
    <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New expense</a>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat label="Expenses · this month" :value="money($monthTotal)" :hint="now()->format('F Y')" icon="coins" tone="amber" />
        <x-admin.stat label="Expenses · this year" :value="money($yearTotal)" :hint="now()->format('Y')" icon="coins" tone="ink" />
        <x-admin.stat label="Income · range" :value="money($rangeIncome)" :hint="$rangeStart->format('j M').' → '.$rangeEnd->format('j M')" icon="dollar" tone="green" />
        <x-admin.stat label="Expenses · range" :value="money($rangeExpense)" :hint="$rangeStart->format('j M').' → '.$rangeEnd->format('j M')" icon="wallet" tone="red" />
    </div>

    <x-admin.card class="mt-4" :padding="'p-5'">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Net position · selected range</p>
                <p class="mt-1 font-display text-2xl font-bold {{ $net >= 0 ? 'text-brand' : 'text-red-600' }}">{{ money($net) }}</p>
            </div>
            <div class="flex gap-8 text-sm">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Income</p>
                    <p class="mt-1 font-mono font-bold text-brand">{{ money($rangeIncome) }}</p>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Expenses</p>
                    <p class="mt-1 font-mono font-bold text-red-600">{{ money($rangeExpense) }}</p>
                </div>
            </div>
        </div>
    </x-admin.card>

    <div class="mt-6" x-data="{ tab: 'transactions' }">
        <div class="mb-4 inline-flex rounded-xl border border-black/10 bg-white p-1 shadow-soft">
            <button type="button" @click="tab = 'transactions'"
                    :class="tab === 'transactions' ? 'bg-brand text-white' : 'text-ink/60 hover:text-ink'"
                    class="rounded-lg px-4 py-2 text-sm font-bold transition">Transactions</button>
            <button type="button" @click="tab = 'budgets'"
                    :class="tab === 'budgets' ? 'bg-brand text-white' : 'text-ink/60 hover:text-ink'"
                    class="rounded-lg px-4 py-2 text-sm font-bold transition">Budgets vs actual</button>
        </div>

        {{-- Transactions --}}
        <div x-show="tab === 'transactions'">
            <x-admin.card :padding="'p-4'">
                <form method="GET" class="flex flex-wrap items-center gap-3">
                    <div class="relative min-w-[14rem] flex-1">
                        <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                        <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title or reference…" class="input w-full pl-9">
                    </div>
                    <select name="category" class="input w-auto">
                        <option value="">All categories</option>
                        @foreach ($categories as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="input w-auto" title="From date">
                    <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="input w-auto" title="To date">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
                    <a href="{{ route('admin.expenses.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
                </form>
            </x-admin.card>

            <x-admin.card class="mt-6" :padding="'p-0'">
                @if ($expenses->isEmpty())
                    <div class="p-6">
                        <x-admin.empty icon="coins" title="No expenses found" text="Adjust your filters or record your first expense.">
                            <x-slot:actions><a href="{{ route('admin.expenses.create') }}" class="btn btn-green">New expense</a></x-slot:actions>
                        </x-admin.empty>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Date</th>
                                    <th class="px-5 py-3 font-bold">Title</th>
                                    <th class="px-5 py-3 font-bold">Category</th>
                                    <th class="px-5 py-3 text-right font-bold">Amount</th>
                                    <th class="px-5 py-3 font-bold">Method</th>
                                    <th class="px-5 py-3 font-bold">Supplier</th>
                                    <th class="px-5 py-3 text-right font-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($expenses as $expense)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3 font-mono text-xs text-ink/70">{{ optional($expense->spent_on)->format('j M Y') }}</td>
                                        <td class="px-5 py-3">
                                            <a href="{{ route('admin.expenses.show', $expense) }}" class="font-bold text-ink hover:text-brand">{{ $expense->title }}</a>
                                            @if ($expense->reference)
                                                <p class="font-mono text-xs text-ink/45">{{ $expense->reference }}</p>
                                            @endif
                                        </td>
                                        <td class="px-5 py-3"><span class="chip">{{ $expense->categoryLabel() }}</span></td>
                                        <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($expense->amount, $expense->currency) }}</td>
                                        <td class="px-5 py-3 text-ink/70">{{ $expense->method ? config('mis.payment_methods.'.$expense->method, ucfirst($expense->method)) : '—' }}</td>
                                        <td class="px-5 py-3 text-ink/70">{{ $expense->supplier->name ?? '—' }}</td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.expenses.show', $expense) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                                <a href="{{ route('admin.expenses.document', $expense) }}" data-no-loader class="icon-action" title="Download PDF"><x-admin.icon name="download" class="h-4 w-4" /></a>
                                                <a href="{{ route('admin.expenses.edit', $expense) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                                <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border-t border-black/5 px-5 py-3">{{ $expenses->links() }}</div>
                @endif
            </x-admin.card>
        </div>

        {{-- Budgets vs actual --}}
        <div x-show="tab === 'budgets'" x-cloak>
            <x-admin.card title="Budgets vs actual" :subtitle="'Period '.$rangeStart->format('Y-m')" :padding="'p-0'">
                @if ($budgets->isEmpty())
                    <div class="p-6">
                        <x-admin.empty icon="coins" title="No budgets set" text="No budget rows recorded for this period." />
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Category</th>
                                    <th class="px-5 py-3 text-right font-bold">Budget</th>
                                    <th class="px-5 py-3 text-right font-bold">Actual</th>
                                    <th class="px-5 py-3 text-right font-bold">Variance</th>
                                    <th class="px-5 py-3 font-bold">Used</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($budgets as $budget)
                                    @php
                                        $actual = (float) ($actualByCategory[$budget->category] ?? 0);
                                        $budgetAmount = (float) $budget->amount;
                                        $variance = $budgetAmount - $actual;
                                        $pct = $budgetAmount > 0 ? min(100, (int) round($actual / $budgetAmount * 100)) : ($actual > 0 ? 100 : 0);
                                    @endphp
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3 font-bold text-ink">{{ $budget->categoryLabel() }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($budgetAmount, $budget->currency) }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($actual, $budget->currency) }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $variance < 0 ? 'text-red-600' : 'text-brand' }}">{{ money($variance, $budget->currency) }}</td>
                                        <td class="px-5 py-3">
                                            <div class="h-2 w-32 overflow-hidden rounded-full bg-black/5">
                                                <div class="h-full rounded-full {{ $pct >= 100 ? 'bg-red-500' : 'bg-brand' }}" style="width: {{ $pct }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>
@endsection
