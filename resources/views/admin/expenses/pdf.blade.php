@extends('pdf.layout')

@php
    $period = ($from?->format('d M Y') ?? 'Start').' → '.($to?->format('d M Y') ?? now()->format('d M Y'));
@endphp

@section('title', 'Expenses · '.now()->format('j M Y'))
@section('doc-title', 'Expenses')
@section('doc-date', $period)

@section('content')
    <h2>Expense register</h2>

    @if ($expenses->isEmpty())
        <p class="muted">No expenses match the selected filters.</p>
    @else
        <table class="items">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th class="num">Amount</th>
                    <th>Method</th>
                    <th>Supplier</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($expenses as $expense)
                    <tr class="{{ $loop->even ? 'alt' : '' }}">
                        <td>{{ optional($expense->spent_on)->format('j M Y') }}</td>
                        <td>
                            {{ $expense->title }}
                            @if ($expense->reference)
                                <br><span class="muted">{{ $expense->reference }}</span>
                            @endif
                        </td>
                        <td>{{ $expense->categoryLabel() }}</td>
                        <td class="num">{{ money($expense->amount, $expense->currency) }}</td>
                        <td>{{ $expense->method ? config('mis.payment_methods.'.$expense->method, ucfirst($expense->method)) : '—' }}</td>
                        <td>{{ $expense->supplier->name ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3">Total · {{ $expenses->count() }} {{ $expenses->count() === 1 ? 'entry' : 'entries' }}</td>
                    <td class="num">{{ money($total) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    @endif
@endsection
