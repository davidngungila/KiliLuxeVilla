@extends('admin.layouts.app')

@php
    $isEdit = $guest->exists;
    $action = $isEdit ? route('admin.guests.update', $guest) : route('admin.guests.store');
@endphp

@section('title', $isEdit ? 'Edit guest' : 'New guest')
@section('heading', $isEdit ? 'Edit guest · '.$guest->name : 'New guest')
@section('subheading', 'Contact details, identification & preferences')

@section('back')
    <a href="{{ route('admin.guests.index') }}" class="btn btn-green btn-sm">← All guests</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Profile">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Full name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $guest->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Date of birth" name="date_of_birth">
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', optional($guest->date_of_birth)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Email" name="email">
                        <input type="email" name="email" value="{{ old('email', $guest->email) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Phone" name="phone">
                        <input type="text" name="phone" value="{{ old('phone', $guest->phone) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Country" name="country">
                        <input type="text" name="country" value="{{ old('country', $guest->country) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="City" name="city">
                        <input type="text" name="city" value="{{ old('city', $guest->city) }}" class="input w-full">
                    </x-admin.field>
                </div>

                <div class="mt-4 grid gap-4">
                    <x-admin.field label="Address" name="address">
                        <textarea name="address" rows="2" class="input w-full">{{ old('address', $guest->address) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Identification">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="ID type" name="id_type">
                        <select name="id_type" class="input w-full">
                            <option value="">— None —</option>
                            @foreach (['passport' => 'Passport', 'national_id' => 'National ID', 'visa' => 'Visa', 'other' => 'Other'] as $key => $label)
                                <option value="{{ $key }}" @selected(old('id_type', $guest->id_type) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="ID number" name="id_number">
                        <input type="text" name="id_number" value="{{ old('id_number', $guest->id_number) }}" class="input w-full">
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Preferences & notes">
                <div class="grid gap-4">
                    <x-admin.field label="Preferences" name="preferences" hint="Room, dietary and comfort preferences.">
                        <textarea name="preferences" rows="3" class="input w-full">{{ old('preferences', $guest->preferences) }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Internal notes" name="notes" hint="Not shared with the guest.">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $guest->notes) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Flags">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="marketing_consent" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('marketing_consent', $guest->marketing_consent))>
                        Marketing consent given
                    </label>
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="blacklisted" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('blacklisted', $guest->blacklisted))>
                        Blacklist this guest
                    </label>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Caution note" name="caution_note" hint="Shown to staff when the guest is blacklisted.">
                        <textarea name="caution_note" rows="3" class="input w-full">{{ old('caution_note', $guest->caution_note) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create guest' }}</button>
                    <a href="{{ $isEdit ? route('admin.guests.show', $guest) : route('admin.guests.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
