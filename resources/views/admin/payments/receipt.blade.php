@extends('pdf.layout')

@php
    $reservation = $payment->reservation;
    $invoice = $payment->invoice;
    $guestName = $reservation->guest_name ?? $invoice->guest_name ?? $payment->guest->name ?? 'Guest';
@endphp

@section('title', 'Receipt · '.($payment->reference ?: '#'.$payment->getKey()))
@section('doc-title', 'Payment Receipt')
@section('doc-number', $payment->reference ?: 'RCP-'.$payment->getKey())
@section('doc-date', optional($payment->paid_on)->format('d M Y'))

@section('content')
    <table class="kv">
        <tr>
            <td>
                <div class="k">Received from</div>
                <div class="v">{{ $guestName }}</div>
            </td>
            <td class="kv-gap"></td>
            <td>
                <div class="k">Payment method</div>
                <div class="v">{{ $payment->methodLabel() }}</div>
            </td>
        </tr>
        @if ($reservation)
            <tr>
                <td>
                    <div class="k">Reservation</div>
                    <div class="v">{{ $reservation->reference }}</div>
                </td>
                <td class="kv-gap"></td>
                <td>
                    <div class="k">Stay</div>
                    <div class="v">{{ optional($reservation->check_in)->format('j M') }} → {{ optional($reservation->check_out)->format('j M Y') }}</div>
                </td>
            </tr>
        @endif
    </table>

    <h2>Payment details</h2>
    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="num">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    {{ $payment->typeLabel() }}
                    @if ($invoice) · invoice {{ $invoice->number }}@endif
                </td>
                <td class="num">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}</td>
            </tr>
        </tbody>
    </table>

    <table class="totals">
        <tr class="grand">
            <td class="lbl">Total received</td>
            <td class="val">{{ $payment->isInflow() ? '' : '−' }}{{ money($payment->amount, $payment->currency) }}</td>
        </tr>
        @if ($invoice)
            <tr>
                <td class="lbl">Invoice balance remaining</td>
                <td class="val">{{ money($invoice->balance, $invoice->currency) }}</td>
            </tr>
        @elseif ($reservation)
            <tr>
                <td class="lbl">Reservation balance remaining</td>
                <td class="val">{{ money($reservation->balance, $reservation->currency) }}</td>
            </tr>
        @endif
    </table>

    <p class="note">Thank you for choosing Kili Luxe Villa. This receipt confirms the payment above.</p>

    @if ($payment->notes)
        <p class="note">{{ $payment->notes }}</p>
    @endif

    <table class="sg">
        <tr>
            <td>Received by (name and signature)</td>
            <td class="sg-gap"></td>
            <td>Guest signature</td>
        </tr>
    </table>
@endsection
