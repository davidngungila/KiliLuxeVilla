@extends('pdf.layout')

@section('title', 'Expense · '.$expense->title)
@section('doc-title', 'Expense voucher')
@section('doc-number', $expense->reference ?: '#'.$expense->getKey())
@section('doc-date', optional($expense->spent_on)->format('d M Y'))

@section('content')
    <h2>Expense details</h2>

    <table class="kv">
        <tr>
            <td>
                <div class="k">Title</div>
                <div class="v">{{ $expense->title }}</div>
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Category</div>
                <div class="v">{{ $expense->categoryLabel() }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="k">Spent on</div>
                <div class="v">{{ optional($expense->spent_on)->format('D, j M Y') }}</div>
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Payment method</div>
                <div class="v">{{ $expense->method ? config('mis.payment_methods.'.$expense->method, ucfirst($expense->method)) : '—' }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="k">Supplier</div>
                <div class="v">{{ $expense->supplier->name ?? '—' }}</div>
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Reference</div>
                <div class="v">{{ $expense->reference ?: '—' }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="k">Recorded by</div>
                <div class="v">{{ $expense->recorder->name ?? '—' }}</div>
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Recorded at</div>
                <div class="v">{{ $expense->created_at->format('j M Y H:i') }}</div>
            </td>
        </tr>
    </table>

    @if ($expense->notes)
        <h2>Notes</h2>
        <div class="box">{{ $expense->notes }}</div>
    @endif

    <h2>Amount</h2>
    <table class="totals">
        <tr>
            <td class="lbl">Expense total</td>
            <td class="val">{{ money($expense->amount, $expense->currency) }}</td>
        </tr>
        <tr class="grand">
            <td class="lbl">Total</td>
            <td class="val">{{ money($expense->amount, $expense->currency) }}</td>
        </tr>
    </table>

    <table class="sg">
        <tr>
            <td>Prepared by · {{ $expense->recorder->name ?? '________________' }}</td>
            <td class="sg-gap"></td>
            <td>Approved by · ________________</td>
        </tr>
    </table>
@endsection
