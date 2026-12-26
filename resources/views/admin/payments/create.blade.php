@extends('admin.layouts.app')

@section('title', 'Record payment')
@section('heading', 'Record payment')
@section('subheading', 'Capture a deposit, balance, refund or adjustment')

@section('back')
    <a href="{{ route('admin.payments.index') }}" class="btn btn-green btn-sm">← All payments</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-6">
        @csrf

        <div class="space-y-6">
            <x-admin.card title="Payment details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Type" name="type" required>
                        <select name="type" class="input w-full">
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(old('type', $payment->type) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Method" name="method" required>
                        <select name="method" class="input w-full">
                            @foreach ($methods as $key => $label)
                                <option value="{{ $key }}" @selected(old('method', $payment->method) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Amount" name="amount" required>
                        <input type="number" step="0.01" name="amount" value="{{ old('amount', $payment->amount) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Currency" name="currency">
                        <select name="currency" class="input w-full">
                            @foreach (['USD', 'TZS', 'EUR', 'GBP', 'KES'] as $code)
                                <option value="{{ $code }}" @selected(old('currency', $payment->currency) === $code)>{{ $code }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Paid on" name="paid_on" required>
                        <input type="date" name="paid_on" value="{{ old('paid_on', optional($payment->paid_on)->format('Y-m-d')) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Reference / M-Pesa code" name="reference">
                        <input type="text" name="reference" value="{{ old('reference', $payment->reference) }}" class="input w-full">
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Link to booking or invoice">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Reservation" name="reservation_id" hint="Optional — the booking this payment belongs to.">
                        <select name="reservation_id" class="input w-full">
                            <option value="">— None —</option>
                            @foreach ($reservations as $res)
                                <option value="{{ $res->id }}" @selected(old('reservation_id', $payment->reservation_id) == $res->id)>
                                    {{ $res->reference }} · {{ $res->guest_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Invoice" name="invoice_id" hint="Optional — recalculates the invoice balance.">
                        <select name="invoice_id" class="input w-full">
                            <option value="">— None —</option>
                            @foreach ($invoices as $invoice)
                                <option value="{{ $invoice->id }}" @selected(old('invoice_id', $payment->invoice_id) == $invoice->id)>
                                    {{ $invoice->number }} · {{ $invoice->guest_name }} · {{ money($invoice->total, $invoice->currency) }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Notes">
                <x-admin.field label="Internal notes" name="notes">
                    <textarea name="notes" rows="4" class="input w-full">{{ old('notes', $payment->notes) }}</textarea>
                </x-admin.field>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> Save payment</button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
