@extends('admin.layouts.app')

@php
    $isEdit = $reservation->exists;
    $action = $isEdit ? route('admin.reservations.update', $reservation) : route('admin.reservations.store');
@endphp

@section('title', $isEdit ? 'Edit reservation' : 'New reservation')
@section('heading', $isEdit ? 'Edit reservation · '.$reservation->reference : 'New reservation')
@section('subheading', 'Record a booking from any channel')

@section('back')
    <a href="{{ route('admin.reservations.index') }}" class="btn btn-green btn-sm">← All reservations</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Guest details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Existing guest" name="guest_id" hint="Leave blank to auto-create a profile.">
                        <select name="guest_id" class="input w-full" x-data="guestAutofill" @change="fill($event)">
                            <option value="">— New / walk-in —</option>
                            @foreach ($guests as $guest)
                                <option value="{{ $guest->id }}"
                                    data-name="{{ $guest->name }}"
                                    data-email="{{ $guest->email }}"
                                    data-phone="{{ $guest->phone }}"
                                    @selected(old('guest_id', $reservation->guest_id) == $guest->id)>
                                    {{ $guest->name }}{{ $guest->phone ? ' · '.$guest->phone : '' }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Guest name" name="guest_name" required>
                        <input type="text" name="guest_name" value="{{ old('guest_name', $reservation->guest_name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Email" name="guest_email">
                        <input type="email" name="guest_email" value="{{ old('guest_email', $reservation->guest_email) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Phone" name="guest_phone">
                        <input type="text" name="guest_phone" value="{{ old('guest_phone', $reservation->guest_phone) }}" class="input w-full">
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Stay details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Check-in" name="check_in" required>
                        <input type="date" name="check_in" value="{{ old('check_in', optional($reservation->check_in)->format('Y-m-d')) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Check-out" name="check_out" required>
                        <input type="date" name="check_out" value="{{ old('check_out', optional($reservation->check_out)->format('Y-m-d')) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Adults" name="adults" required>
                        <input type="number" name="adults" min="1" max="20" value="{{ old('adults', $reservation->adults ?? 2) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Children" name="children" required>
                        <input type="number" name="children" min="0" max="20" value="{{ old('children', $reservation->children ?? 0) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Booking source" name="source" required>
                        <select name="source" class="input w-full">
                            @foreach ($sources as $key => $label)
                                <option value="{{ $key }}" @selected(old('source', $reservation->source) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Status" name="status" required>
                        <select name="status" class="input w-full">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $reservation->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Promo code" name="promo_code">
                        <input type="text" name="promo_code" value="{{ old('promo_code', $reservation->promo_code) }}" class="input w-full uppercase">
                    </x-admin.field>
                    <x-admin.field label="Security deposit" name="security_deposit" hint="Held against damages.">
                        <input type="number" step="0.01" min="0" name="security_deposit" value="{{ old('security_deposit', $reservation->security_deposit ?? 0) }}" class="input w-full">
                    </x-admin.field>
                </div>

                <div class="mt-4 grid gap-4">
                    <x-admin.field label="Special requests" name="special_requests">
                        <textarea name="special_requests" rows="3" class="input w-full">{{ old('special_requests', $reservation->special_requests) }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Internal notes" name="internal_notes" hint="Not shared with the guest.">
                        <textarea name="internal_notes" rows="3" class="input w-full">{{ old('internal_notes', $reservation->internal_notes) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Pricing">
                @if ($ratePlan)
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Base nightly</dt><dd class="font-bold">{{ money($ratePlan->base_nightly, $ratePlan->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Weekend nightly</dt><dd class="font-bold">{{ money($ratePlan->weekend_nightly, $ratePlan->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Cleaning fee</dt><dd class="font-bold">{{ money($ratePlan->cleaning_fee, $ratePlan->currency) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Extra guest</dt><dd class="font-bold">{{ money($ratePlan->extra_guest_fee, $ratePlan->currency) }} after {{ $ratePlan->extra_guest_after }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Tax</dt><dd class="font-bold">{{ rtrim(rtrim(number_format((float) $ratePlan->tax_percent, 2), '0'), '.') }}%</dd></div>
                    </dl>
                    <p class="mt-3 rounded-xl bg-sand px-3 py-2 text-xs text-ink/55">Totals are computed automatically when you save.</p>
                @else
                    <p class="text-sm text-amber-700">No rate plan configured. <a href="{{ route('admin.rates.index') }}" class="font-bold underline">Set up rates →</a></p>
                @endif
            </x-admin.card>

            @if ($isEdit)
                <x-admin.card title="Recorded totals">
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Subtotal</dt><dd class="font-bold">{{ money($reservation->subtotal) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Discount</dt><dd class="font-bold">−{{ money($reservation->discount) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Tax</dt><dd class="font-bold">{{ money($reservation->tax) }}</dd></div>
                        <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Total</dt><dd class="font-display font-bold">{{ money($reservation->total) }}</dd></div>
                        <div class="flex justify-between"><dt class="font-bold">Paid</dt><dd class="font-bold text-brand">{{ money($reservation->paid) }}</dd></div>
                        <div class="flex justify-between"><dt class="font-bold">Balance</dt><dd class="font-bold {{ (float) $reservation->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($reservation->balance) }}</dd></div>
                    </dl>
                </x-admin.card>
            @endif

            <x-admin.card>
                <label class="flex items-center gap-3 text-sm font-bold">
                    <input type="checkbox" name="send_confirmation" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('send_confirmation'))>
                    Email a confirmation on save
                </label>
                <div class="mt-4 flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create booking' }}</button>
                    <a href="{{ $isEdit ? route('admin.reservations.show', $reservation) : route('admin.reservations.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
