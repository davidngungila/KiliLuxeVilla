@extends('admin.layouts.app')

@php
    $isEdit = $invoice->exists;
    $action = $isEdit ? route('admin.invoices.update', $invoice) : route('admin.invoices.store');
    $currencies = ['USD', 'TZS', 'EUR', 'GBP', 'KES'];
    $existingItems = old('description')
        ? collect(old('description'))->map(fn ($d, $i) => [
            'description' => $d,
            'quantity' => old('quantity.'.$i, 1),
            'unit_price' => old('unit_price.'.$i, 0),
        ])->values()->all()
        : $invoice->items->map(fn ($it) => [
            'description' => $it->description,
            'quantity' => (float) $it->quantity,
            'unit_price' => (float) $it->unit_price,
        ])->values()->all();
@endphp

@section('title', $isEdit ? 'Edit '.$invoice->number : 'New invoice')
@section('heading', $isEdit ? 'Edit '.$invoice->number : 'New invoice')
@section('subheading', 'Issue an invoice or receipt to a guest')

@section('back')
    <a href="{{ route('admin.invoices.index') }}" class="btn btn-green btn-sm">← All invoices</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}"
          x-data="{
              items: @js($existingItems),
              discount: {{ (float) old('discount', $invoice->discount ?? 0) }},
              tax: {{ (float) old('tax', $invoice->tax ?? 0) }},
              currency: @js(old('currency', $invoice->currency ?? setting('currency', 'USD'))),
              init() { if (! this.items.length) this.addItem(); },
              addItem() { this.items.push({ description: '', quantity: 1, unit_price: 0 }); },
              removeItem(index) { this.items.splice(index, 1); if (! this.items.length) this.addItem(); },
              lineTotal(item) { return (Number(item.quantity) || 0) * (Number(item.unit_price) || 0); },
              get subtotal() { return this.items.reduce((sum, item) => sum + this.lineTotal(item), 0); },
              get total() { return this.subtotal - (Number(this.discount) || 0) + (Number(this.tax) || 0); },
              money(value) { return (Number(value) || 0).toFixed(2); },
              pickReservation(event) {
                  const option = event.target.selectedOptions[0];
                  if (! option || ! option.value) return;
                  const form = this.$root;
                  if (option.dataset.name) form.querySelector('[name=guest_name]').value = option.dataset.name;
                  if (option.dataset.email) form.querySelector('[name=guest_email]').value = option.dataset.email;
                  if (option.dataset.phone) form.querySelector('[name=guest_phone]').value = option.dataset.phone;
              },
          }"
          class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Document">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Type" name="type" required>
                        @if ($isEdit)
                            <input type="hidden" name="type" value="{{ $invoice->type }}">
                            <p class="input w-full bg-sand">{{ ucfirst($invoice->type) }}</p>
                        @else
                            <select name="type" class="input w-full">
                                <option value="invoice" @selected(old('type', $invoice->type) === 'invoice')>Invoice</option>
                                <option value="receipt" @selected(old('type', $invoice->type) === 'receipt')>Receipt</option>
                            </select>
                        @endif
                    </x-admin.field>
                    <x-admin.field label="Reservation" name="reservation_id" hint="Optional — links the document to a booking.">
                        <select name="reservation_id" class="input w-full" @change="pickReservation($event)">
                            <option value="">— None —</option>
                            @foreach ($reservations as $res)
                                <option value="{{ $res->id }}"
                                        data-name="{{ $res->guest_name }}"
                                        data-email="{{ $res->guest_email }}"
                                        data-phone="{{ $res->guest_phone }}"
                                        @selected(old('reservation_id', $invoice->reservation_id) == $res->id)>
                                    {{ $res->reference }} · {{ $res->guest_name }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Issue date" name="issue_date" required>
                        <input type="date" name="issue_date" value="{{ old('issue_date', optional($invoice->issue_date)->format('Y-m-d')) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Due date" name="due_date">
                        <input type="date" name="due_date" value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Guest name" name="guest_name" required>
                        <input type="text" name="guest_name" value="{{ old('guest_name', $invoice->guest_name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Currency" name="currency" required>
                        <select name="currency" class="input w-full" x-model="currency">
                            @foreach ($currencies as $code)
                                <option value="{{ $code }}" @selected(old('currency', $invoice->currency ?? setting('currency', 'USD')) === $code)>{{ $code }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Email" name="guest_email">
                        <input type="email" name="guest_email" value="{{ old('guest_email', $invoice->guest_email) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Phone" name="guest_phone">
                        <input type="text" name="guest_phone" value="{{ old('guest_phone', $invoice->guest_phone) }}" class="input w-full">
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Line items" :padding="'p-0'">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                            <tr>
                                <th class="px-5 py-3 font-bold">Description</th>
                                <th class="px-5 py-3 font-bold">Qty</th>
                                <th class="px-5 py-3 font-bold">Unit price</th>
                                <th class="px-5 py-3 text-right font-bold">Amount</th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            <template x-for="(item, index) in items" :key="index">
                                <tr>
                                    <td class="px-5 py-2">
                                        <input type="text" :name="'description[' + index + ']'" x-model="item.description" class="input w-full" placeholder="Description">
                                    </td>
                                    <td class="px-5 py-2">
                                        <input type="number" step="0.01" min="0" :name="'quantity[' + index + ']'" x-model.number="item.quantity" class="input w-24">
                                    </td>
                                    <td class="px-5 py-2">
                                        <input type="number" step="0.01" min="0" :name="'unit_price[' + index + ']'" x-model.number="item.unit_price" class="input w-32">
                                    </td>
                                    <td class="px-5 py-2 text-right font-mono text-xs font-bold text-ink" x-text="money(lineTotal(item))"></td>
                                    <td class="px-5 py-2 text-right">
                                        <button type="button" class="icon-action is-danger" title="Remove" @click="removeItem(index)"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-black/5 px-5 py-3">
                    <button type="button" class="btn btn-ink-outline" @click="addItem()"><x-admin.icon name="plus" class="h-4 w-4" /> Add line</button>
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Totals">
                <div class="space-y-4">
                    <x-admin.field label="Discount" name="discount">
                        <input type="number" step="0.01" min="0" name="discount" x-model.number="discount" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Tax" name="tax">
                        <input type="number" step="0.01" min="0" name="tax" x-model.number="tax" class="input w-full">
                    </x-admin.field>
                </div>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Subtotal</dt><dd class="font-bold" x-text="money(subtotal)"></dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Discount</dt><dd class="font-bold" x-text="'−' + money(discount)"></dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Tax</dt><dd class="font-bold" x-text="money(tax)"></dd></div>
                    <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Total</dt><dd class="font-display font-bold" x-text="money(total)"></dd></div>
                </dl>
            </x-admin.card>

            <x-admin.card title="Notes">
                <x-admin.field label="Internal notes" name="notes">
                    <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $invoice->notes) }}</textarea>
                </x-admin.field>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create invoice' }}</button>
                    <a href="{{ $isEdit ? route('admin.invoices.show', $invoice) : route('admin.invoices.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
