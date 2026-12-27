@extends('admin.layouts.app')

@section('title', 'Guests')
@section('heading', 'Guests')
@section('subheading', 'Guest profiles, contacts & ID documents')

@section('actions')
    <a href="{{ route('admin.guests.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New guest</a>
@endsection

@section('content')
    @php $activeView = request('view', 'all'); @endphp
    @include('admin.partials.module-tabs')

    @if ($activeView !== 'all')
        @include('admin.partials.in-progress')
    @else
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone, ID…" class="input w-full pl-9">
            </div>
            <select name="blacklisted" class="input w-auto">
                <option value="">All guests</option>
                <option value="1" @selected((string) ($filters['blacklisted'] ?? '') === '1')>Blacklisted only</option>
                <option value="0" @selected((string) ($filters['blacklisted'] ?? '') === '0')>Not blacklisted</option>
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.guests.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($guests->isEmpty())
            <div class="p-6"><x-admin.empty icon="users" title="No guests found" text="Adjust your filters or add a new guest profile.">
                <x-slot:actions><a href="{{ route('admin.guests.create') }}" class="btn btn-green">New guest</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Contact</th>
                            <th class="px-5 py-3 font-bold">Location</th>
                            <th class="px-5 py-3 font-bold">ID</th>
                            <th class="px-5 py-3 text-right font-bold">Stays</th>
                            <th class="px-5 py-3 font-bold">Flags</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($guests as $guest)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand/10 font-display text-sm font-bold text-brand">{{ strtoupper(substr($guest->name, 0, 1)) }}</span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.guests.show', $guest) }}" class="font-bold text-ink hover:text-brand">{{ $guest->name }}</a>
                                            @if ($guest->isRepeat())
                                                <p class="text-xs text-ink/45">Repeat guest</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    <p>{{ $guest->email ?: '—' }}</p>
                                    <p class="text-xs text-ink/45">{{ $guest->phone ?: '—' }}</p>
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    {{ $guest->city ?: '—' }}{{ $guest->country ? ', '.$guest->country : '' }}
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    @if ($guest->id_number)
                                        <span class="chip">{{ ucfirst(str_replace('_', ' ', (string) $guest->id_type)) }}</span>
                                        <span class="block font-mono text-xs text-ink/45">{{ $guest->id_number }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ $guest->total_stays }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex flex-wrap gap-1">
                                        @if ($guest->blacklisted)
                                            <x-admin.badge tone="red">Blacklisted</x-admin.badge>
                                        @endif
                                        @if ($guest->marketing_consent)
                                            <x-admin.badge tone="green">Marketing</x-admin.badge>
                                        @endif
                                        @unless ($guest->blacklisted || $guest->marketing_consent)
                                            <span class="text-xs text-ink/35">—</span>
                                        @endunless
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.guests.show', $guest) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.guests.edit', $guest) }}" class="icon-action" title="Edit" data-no-modal><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $guests->links() }}</div>
        @endif
    </x-admin.card>
    @endif
@endsection
