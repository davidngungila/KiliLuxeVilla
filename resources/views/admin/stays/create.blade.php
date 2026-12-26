@extends('admin.layouts.app')

@section('title', 'New check-in')
@section('heading', 'New check-in')
@section('subheading', 'Start a stay from a confirmed reservation')

@section('back')
    <a href="{{ route('admin.stays.index') }}" class="btn btn-green btn-sm">← All check-in &amp; out</a>
@endsection

@section('content')
    <form method="POST" action="{{ route('admin.stays.store') }}" class="space-y-6">
        @csrf

        <div class="space-y-6">
            <x-admin.card title="Reservation">
                @if ($reservations->isEmpty())
                    <x-admin.empty icon="calendar" title="No reservations ready for check-in" text="Only confirmed or checked-in reservations without a stay can be checked in.">
                        <x-slot:actions><a href="{{ route('admin.reservations.index') }}" class="btn btn-outline">View reservations</a></x-slot:actions>
                    </x-admin.empty>
                @else
                    <x-admin.field label="Reservation" name="reservation_id" required hint="Only bookings without an existing stay are listed.">
                        <select name="reservation_id" class="input w-full">
                            @foreach ($reservations as $reservation)
                                <option value="{{ $reservation->id }}" @selected(old('reservation_id') == $reservation->id)>
                                    {{ $reservation->reference }} · {{ $reservation->guest_name }} · {{ $reservation->check_in->format('j M') }} → {{ $reservation->check_out->format('j M Y') }}
                                </option>
                            @endforeach
                        </select>
                    </x-admin.field>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <x-admin.field label="Guest count" name="guest_count">
                            <input type="number" name="guest_count" min="1" value="{{ old('guest_count') }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Arrival time" name="arrival_time">
                            <input type="text" name="arrival_time" value="{{ old('arrival_time') }}" placeholder="e.g. 14:30" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Departure time" name="departure_time">
                            <input type="text" name="departure_time" value="{{ old('departure_time') }}" placeholder="e.g. 10:00" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Access notes" name="access_notes">
                            <input type="text" name="access_notes" value="{{ old('access_notes') }}" class="input w-full">
                        </x-admin.field>
                    </div>
                @endif
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Options">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="early_check_in" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('early_check_in'))>
                        Early check-in
                    </label>
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="late_check_out" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('late_check_out'))>
                        Late check-out requested
                    </label>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1" @disabled($reservations->isEmpty())><x-admin.icon name="key" class="h-4 w-4" /> Start check-in</button>
                    <a href="{{ route('admin.stays.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
