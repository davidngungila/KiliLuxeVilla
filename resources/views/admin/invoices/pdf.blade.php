@extends('pdf.layout')

@php
    $isReceipt = $invoice->type === 'receipt';
@endphp

@section('title', $invoice->number)
@section('doc-title', $isReceipt ? 'Receipt' : 'Invoice')
@section('doc-number', $invoice->number)
@section('doc-date', now()->format('d M Y'))

@section('content')
    <table class="kv">
        <tr>
            <td>
                <div class="k">Billed to</div>
                <div class="v">{{ $invoice->guest_name }}</div>
                @if ($invoice->guest_email)<div class="muted">{{ $invoice->guest_email }}</div>@endif
                @if ($invoice->guest_phone)<div class="muted">{{ $invoice->guest_phone }}</div>@endif
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Issue date</div>
                <div class="v">{{ optional($invoice->issue_date)->format('j M Y') }}</div>
            </td>
            <td>
                <div class="k">Due date</div>
                <div class="v">{{ $invoice->due_date ? $invoice->due_date->format('j M Y') : '—' }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="k">Status</div>
                <div class="v"><span class="status">{{ $invoice->statusLabel() }}</span></div>
            </td>
            <td class="kv-gap"></td>
            <td colspan="2">
                <div class="k">Reservation</div>
                <div class="v">{{ $invoice->reservation->reference ?? '—' }}</div>
            </td>
        </tr>
    </table>

    <h2>Charges</h2>
    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="num">Qty</th>
                <th class="num">Unit price</th>
                <th class="num">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoice->items as $item)
                <tr class="{{ $loop->even ? 'alt' : '' }}">
                    <td>{{ $item->description }}</td>
                    <td class="num">{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }}</td>
                    <td class="num">{{ money($item->unit_price, $invoice->currency) }}</td>
                    <td class="num">{{ money($item->amount, $invoice->currency) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No line items.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="totals">
        <tr><td class="lbl">Subtotal</td><td class="val">{{ money($invoice->subtotal, $invoice->currency) }}</td></tr>
        <tr><td class="lbl">Discount</td><td class="val">−{{ money($invoice->discount, $invoice->currency) }}</td></tr>
        <tr><td class="lbl">Tax</td><td class="val">{{ money($invoice->tax, $invoice->currency) }}</td></tr>
        <tr class="grand"><td class="lbl">Total</td><td class="val">{{ money($invoice->total, $invoice->currency) }}</td></tr>
        <tr><td class="lbl">Paid</td><td class="val">{{ money($invoice->amount_paid, $invoice->currency) }}</td></tr>
        <tr><td class="lbl">Balance due</td><td class="val">{{ money($invoice->balance, $invoice->currency) }}</td></tr>
    </table>

    <h2>Payment methods</h2>
    <p class="note">M-Pesa · Tigo Pesa · Airtel Money · Bank transfer · Cash. Quote the document number above with your payment.</p>

    @if ($invoice->notes)
        <p class="note">{{ $invoice->notes }}</p>
    @endif

    <table class="sg">
        <tr>
            <td>Received by</td>
            <td class="sg-gap"></td>
            <td>For Kili Luxe Villa</td>
        </tr>
    </table>
@endsection
