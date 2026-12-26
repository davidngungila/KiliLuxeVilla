@extends('admin.layouts.app')

@section('title', 'Stay · '.($reservation->reference ?? 'Check-in'))
@section('heading', 'Check-in & out · '.($reservation->reference ?? 'Stay'))
@section('subheading', ($guest->name ?? $reservation->guest_name ?? 'Guest').($reservation ? ' · '.$reservation->check_in->format('j M').' → '.$reservation->check_out->format('j M Y') : ''))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Check-in action / checklist --}}
            <x-admin.card title="Check-in" :subtitle="$stay->checked_in_at ? 'Checked in '.$stay->checked_in_at->format('j M Y H:i') : 'Complete the arrival checklist'">
                @if ($stay->checked_in_at)
                    <ul class="grid gap-2 sm:grid-cols-2">
                        @foreach ($checkinKeys as $key)
                            @php $done = (bool) ($stay->checkin_checklist[$key] ?? false); @endphp
                            <li class="flex items-center gap-2 text-sm">
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full {{ $done ? 'bg-brand text-white' : 'bg-black/5 text-ink/30' }}">
                                    <x-admin.icon name="check" class="h-3 w-3" />
                                </span>
                                <span class="{{ $done ? 'text-ink' : 'text-ink/45' }}">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <form method="POST" action="{{ route('admin.stays.checkin', $stay) }}" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-admin.field label="Guest count" name="guest_count">
                                <input type="number" name="guest_count" min="1" value="{{ old('guest_count', $stay->guest_count) }}" class="input w-full">
                            </x-admin.field>
                            <x-admin.field label="Arrival time" name="arrival_time">
                                <input type="text" name="arrival_time" value="{{ old('arrival_time', $stay->arrival_time) }}" placeholder="e.g. 14:30" class="input w-full">
                            </x-admin.field>
                        </div>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($checkinKeys as $key)
                                <label class="flex items-center gap-3 text-sm font-bold">
                                    <input type="checkbox" name="checkin_checklist[{{ $key }}]" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('checkin_checklist.'.$key, $stay->checkin_checklist[$key] ?? false))>
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </label>
                            @endforeach
                        </div>
                        <button class="btn btn-green"><x-admin.icon name="key" class="h-4 w-4" /> Confirm check-in</button>
                    </form>
                @endif
            </x-admin.card>

            {{-- Stay details --}}
            <x-admin.card title="Stay details">
                <form method="POST" action="{{ route('admin.stays.update', $stay) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.field label="Guest count" name="guest_count">
                            <input type="number" name="guest_count" min="1" value="{{ old('guest_count', $stay->guest_count) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Deposit held" name="deposit_held">
                            <input type="number" step="0.01" min="0" name="deposit_held" value="{{ old('deposit_held', $stay->deposit_held) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Arrival time" name="arrival_time">
                            <input type="text" name="arrival_time" value="{{ old('arrival_time', $stay->arrival_time) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Departure time" name="departure_time">
                            <input type="text" name="departure_time" value="{{ old('departure_time', $stay->departure_time) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Key issued to" name="key_issued">
                            <input type="text" name="key_issued" value="{{ old('key_issued', $stay->key_issued) }}" class="input w-full">
                        </x-admin.field>
                        <div class="flex flex-col justify-center gap-3 pt-2">
                            <label class="flex items-center gap-3 text-sm font-bold">
                                <input type="checkbox" name="early_check_in" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('early_check_in', $stay->early_check_in))>
                                Early check-in
                            </label>
                            <label class="flex items-center gap-3 text-sm font-bold">
                                <input type="checkbox" name="late_check_out" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('late_check_out', $stay->late_check_out))>
                                Late check-out
                            </label>
                        </div>
                    </div>
                    <x-admin.field label="Access notes" name="access_notes">
                        <textarea name="access_notes" rows="2" class="input w-full">{{ old('access_notes', $stay->access_notes) }}</textarea>
                    </x-admin.field>
                    <x-admin.field label="Internal notes" name="notes">
                        <textarea name="notes" rows="2" class="input w-full">{{ old('notes', $stay->notes) }}</textarea>
                    </x-admin.field>
                    <button class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save details</button>
                </form>
            </x-admin.card>

            {{-- Check-out --}}
            <x-admin.card title="Check-out" :subtitle="$stay->checked_out_at ? 'Checked out '.$stay->checked_out_at->format('j M Y H:i') : 'Complete the departure checklist'">
                @if ($stay->checked_out_at)
                    <ul class="grid gap-2 sm:grid-cols-2">
                        @foreach ($checkoutKeys as $key)
                            @php $done = (bool) ($stay->checkout_checklist[$key] ?? false); @endphp
                            <li class="flex items-center gap-2 text-sm">
                                <span class="grid h-5 w-5 shrink-0 place-items-center rounded-full {{ $done ? 'bg-brand text-white' : 'bg-black/5 text-ink/30' }}">
                                    <x-admin.icon name="check" class="h-3 w-3" />
                                </span>
                                <span class="{{ $done ? 'text-ink' : 'text-ink/45' }}">{{ ucwords(str_replace('_', ' ', $key)) }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-5 space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Damage notes</dt><dd class="font-bold">{{ $stay->damage_notes ?: '—' }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Damage charge</dt><dd class="font-bold">{{ money($stay->damage_charge) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Deposit returned</dt><dd class="font-bold">{{ money($stay->deposit_returned) }}</dd></div>
                    </dl>

                    @if (! empty($stay->checkout_photos))
                        <div class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4">
                            @foreach ($stay->checkout_photos as $photo)
                                <a href="{{ asset('storage/'.$photo) }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-lg border border-black/5">
                                    <img src="{{ asset('storage/'.$photo) }}" alt="Check-out photo" class="h-24 w-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    @endif
                @else
                    <form method="POST" action="{{ route('admin.stays.checkout', $stay) }}" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-admin.field label="Departure time" name="departure_time">
                                <input type="text" name="departure_time" value="{{ old('departure_time', $stay->departure_time) }}" placeholder="e.g. 10:00" class="input w-full">
                            </x-admin.field>
                            <div class="flex items-end pb-2">
                                <label class="flex items-center gap-3 text-sm font-bold">
                                    <input type="checkbox" name="late_check_out" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('late_check_out', $stay->late_check_out))>
                                    Late check-out
                                </label>
                            </div>
                        </div>

                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($checkoutKeys as $key)
                                <label class="flex items-center gap-3 text-sm font-bold">
                                    <input type="checkbox" name="checkout_checklist[{{ $key }}]" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('checkout_checklist.'.$key, $stay->checkout_checklist[$key] ?? false))>
                                    {{ ucwords(str_replace('_', ' ', $key)) }}
                                </label>
                            @endforeach
                        </div>

                        <x-admin.field label="Damage notes" name="damage_notes">
                            <textarea name="damage_notes" rows="2" class="input w-full">{{ old('damage_notes', $stay->damage_notes) }}</textarea>
                        </x-admin.field>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <x-admin.field label="Damage charge" name="damage_charge">
                                <input type="number" step="0.01" min="0" name="damage_charge" value="{{ old('damage_charge', $stay->damage_charge) }}" class="input w-full">
                            </x-admin.field>
                            <x-admin.field label="Deposit returned" name="deposit_returned">
                                <input type="number" step="0.01" min="0" name="deposit_returned" value="{{ old('deposit_returned', $stay->deposit_returned) }}" class="input w-full">
                            </x-admin.field>
                        </div>

                        <x-admin.field label="Check-out photos" name="checkout_photos" hint="Optional — evidence of the villa's condition.">
                            <input type="file" name="checkout_photos[]" accept="image/*" multiple class="input w-full">
                        </x-admin.field>

                        <button class="btn btn-gold"><x-admin.icon name="check" class="h-4 w-4" /> Confirm check-out</button>
                    </form>
                @endif
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Summary">
                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-ink/55">Status</dt>
                        <dd>
                            @if ($stay->checked_out_at)
                                <x-admin.badge tone="purple">Checked-out</x-admin.badge>
                            @elseif ($stay->isCheckedIn())
                                <x-admin.badge tone="blue">Checked-in</x-admin.badge>
                            @else
                                <x-admin.badge tone="amber">Awaiting check-in</x-admin.badge>
                            @endif
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-ink/55">Housekeeping</dt>
                        <dd><x-admin.badge :tone="['dirty' => 'red', 'cleaning' => 'amber', 'inspected' => 'blue', 'ready' => 'green', 'done' => 'green'][$stay->housekeeping_status] ?? 'ink'">{{ ucfirst((string) $stay->housekeeping_status) }}</x-admin.badge></dd>
                    </div>
                    @if ($reservation)
                        <div class="flex items-center justify-between gap-3 border-t border-black/5 pt-3">
                            <dt class="text-ink/55">Reservation</dt>
                            <dd><a href="{{ route('admin.reservations.show', $reservation) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $reservation->reference }}</a></dd>
                        </div>
                    @endif
                    @if ($guest)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-ink/55">Guest</dt>
                            <dd><a href="{{ route('admin.guests.show', $guest) }}" class="font-bold text-brand hover:underline">{{ $guest->name }}</a></dd>
                        </div>
                    @endif
                    <div class="flex justify-between border-t border-black/5 pt-3"><dt class="text-ink/55">Checked in by</dt><dd class="font-bold">{{ $stay->checkedInBy->name ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Checked out by</dt><dd class="font-bold">{{ $stay->checkedOutBy->name ?? '—' }}</dd></div>
                </dl>
            </x-admin.card>

            <x-admin.card title="Key & access">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Key issued to</dt><dd class="font-bold">{{ $stay->key_issued ?: '—' }}</dd></div>
                    <div><dt class="text-ink/55">Access notes</dt><dd class="mt-1 text-ink/70">{{ $stay->access_notes ?: '—' }}</dd></div>
                </dl>
            </x-admin.card>

            <x-admin.card title="Deposit & damages">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Deposit held</dt><dd class="font-bold">{{ money($stay->deposit_held) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Damage charge</dt><dd class="font-bold">{{ money($stay->damage_charge) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Deposit returned</dt><dd class="font-bold">{{ money($stay->deposit_returned) }}</dd></div>
                </dl>
            </x-admin.card>

            <x-admin.card>
                <a href="{{ route('admin.stays.index') }}" class="btn btn-outline w-full"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All stays</a>
            </x-admin.card>
        </div>
    </div>
@endsection
