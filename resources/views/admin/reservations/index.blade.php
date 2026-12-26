@extends('admin.layouts.app')

@section('title', 'Reservations')
@section('heading', 'Reservations')
@section('subheading', 'Every booking, from every channel')

@section('actions')
    <a href="{{ route('admin.calendar.index') }}" class="btn btn-soft"><x-admin.icon name="calendar" class="h-4 w-4" /> Calendar</a>
    <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New booking</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search guest, reference, phone…" class="input w-full pl-9">
            </div>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="source" class="input w-auto">
                <option value="">All sources</option>
                @foreach ($sources as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['source'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.reservations.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($reservations->isEmpty())
            <div class="p-6"><x-admin.empty icon="calendar" title="No reservations found" text="Adjust your filters or create a new booking.">
                <x-slot:actions><a href="{{ route('admin.reservations.create') }}" class="btn btn-green">New booking</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Reference</th>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Stay</th>
                            <th class="px-5 py-3 font-bold">Source</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Total</th>
                            <th class="px-5 py-3 text-right font-bold">Balance</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($reservations as $res)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.reservations.show', $res) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $res->reference }}</a>
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $res->guest_name }}</p>
                                    <p class="text-xs text-ink/45">{{ $res->guest_phone ?: $res->guest_email }}</p>
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    {{ $res->check_in->format('j M') }} → {{ $res->check_out->format('j M Y') }}
                                    <span class="block text-xs text-ink/45">{{ $res->nights }} nights · {{ $res->adults + $res->children }} guests</span>
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $res->sourceLabel() }}</span></td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$res->statusTone()">{{ $res->statusLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($res->total) }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ (float) $res->balance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($res->balance) }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.reservations.show', $res) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.reservations.edit', $res) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $reservations->links() }}</div>
        @endif
    </x-admin.card>
@endsection
