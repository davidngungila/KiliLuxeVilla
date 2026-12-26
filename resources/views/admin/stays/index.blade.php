@extends('admin.layouts.app')

@section('title', 'Check-in & out')
@section('heading', 'Check-in & out')
@section('subheading', 'Arrivals, departures, keys & deposits')

@section('actions')
    <a href="{{ route('admin.stays.create') }}" class="btn btn-primary"><x-admin.icon name="key" class="h-4 w-4" /> New check-in</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search reference or guest…" class="input w-full pl-9">
            </div>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.stays.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($stays->isEmpty())
            <div class="p-6"><x-admin.empty icon="key" title="No stays found" text="Start a check-in from a confirmed reservation.">
                <x-slot:actions><a href="{{ route('admin.stays.create') }}" class="btn btn-green">New check-in</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Reservation</th>
                            <th class="px-5 py-3 font-bold">Stay</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 font-bold">Housekeeping</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($stays as $stay)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $stay->guest->name ?? $stay->reservation->guest_name ?? '—' }}</p>
                                    <p class="text-xs text-ink/45">{{ $stay->guest_count }} guest(s)</p>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($stay->reservation)
                                        <a href="{{ route('admin.reservations.show', $stay->reservation) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $stay->reservation->reference }}</a>
                                        <span class="block text-xs text-ink/45">{{ $stay->reservation->check_in->format('j M') }} → {{ $stay->reservation->check_out->format('j M Y') }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    @if ($stay->checked_in_at)
                                        <span class="block text-xs">In: {{ $stay->checked_in_at->format('j M Y H:i') }}</span>
                                    @else
                                        <span class="block text-xs text-ink/45">Not checked in</span>
                                    @endif
                                    @if ($stay->checked_out_at)
                                        <span class="block text-xs">Out: {{ $stay->checked_out_at->format('j M Y H:i') }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    @if ($stay->checked_out_at)
                                        <x-admin.badge tone="purple">Checked-out</x-admin.badge>
                                    @elseif ($stay->isCheckedIn())
                                        <x-admin.badge tone="blue">Checked-in</x-admin.badge>
                                    @else
                                        <x-admin.badge tone="amber">Awaiting check-in</x-admin.badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <x-admin.badge :tone="['dirty' => 'red', 'cleaning' => 'amber', 'inspected' => 'blue', 'ready' => 'green', 'done' => 'green'][$stay->housekeeping_status] ?? 'ink'">{{ ucfirst((string) $stay->housekeeping_status) }}</x-admin.badge>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.stays.show', $stay) }}" class="icon-action" title="Open"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $stays->links() }}</div>
        @endif
    </x-admin.card>
@endsection
