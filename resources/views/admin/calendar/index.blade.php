@extends('admin.layouts.app')

@section('title', 'Calendar')
@section('heading', 'Calendar')
@section('subheading', 'Availability across every source')

@section('actions')
    <a href="{{ $icalUrl }}" data-no-loader class="btn btn-soft"><x-admin.icon name="download" class="h-4 w-4" /> iCal feed</a>
    <a href="{{ route('admin.reservations.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New booking</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <div class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-1 rounded-xl border border-black/10 p-1">
                <a href="{{ route('admin.calendar.index', ['view' => 'month', 'date' => $anchor->toDateString()]) }}"
                   class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $view === 'month' ? 'bg-brand text-white' : 'text-ink/60' }}">Month</a>
                <a href="{{ route('admin.calendar.index', ['view' => 'week', 'date' => $anchor->toDateString()]) }}"
                   class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $view === 'week' ? 'bg-brand text-white' : 'text-ink/60' }}">Week</a>
            </div>

            <div class="flex items-center gap-1">
                <a href="{{ route('admin.calendar.index', ['view' => $view, 'date' => $prev]) }}" class="icon-action"><x-admin.icon name="arrow-left" class="h-4 w-4" /></a>
                <a href="{{ route('admin.calendar.index', ['view' => $view, 'date' => now()->toDateString()]) }}" class="btn btn-outline">Today</a>
                <a href="{{ route('admin.calendar.index', ['view' => $view, 'date' => $next]) }}" class="icon-action"><x-admin.icon name="arrow-right" class="h-4 w-4" /></a>
            </div>

            <h2 class="font-display text-lg font-bold text-ink">
                {{ $view === 'month' ? $anchor->format('F Y') : $gridStart->format('j M').' – '.$gridEnd->format('j M Y') }}
            </h2>
        </div>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        <div class="grid grid-cols-7 border-b border-black/5 bg-sand/60 text-center text-xs font-bold uppercase tracking-wide text-ink/50">
            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $dow)
                <div class="px-2 py-2">{{ $dow }}</div>
            @endforeach
        </div>
        <div class="grid grid-cols-7">
            @foreach ($days as $day)
                @php
                    $tone = [
                        'free' => 'bg-white',
                        'booked' => 'bg-blue-50',
                        'occupied' => 'bg-brand/10',
                        'blocked' => 'bg-amber-50',
                    ][$day['state']] ?? 'bg-white';
                    $dot = ['free' => 'bg-black/10', 'booked' => 'bg-blue-400', 'occupied' => 'bg-brand', 'blocked' => 'bg-amber-400'][$day['state']];
                @endphp
                <div class="min-h-[5.5rem] border-b border-r border-black/5 p-2 {{ $tone }} {{ $day['in_month'] ? '' : 'opacity-40' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold {{ $day['today'] ? 'grid h-6 w-6 place-items-center rounded-full bg-brand text-white' : 'text-ink/60' }}">{{ $day['date']->format('j') }}</span>
                        <span class="h-2 w-2 rounded-full {{ $dot }}"></span>
                    </div>
                    @if ($day['label'])
                        <p class="mt-1 truncate text-[0.7rem] font-bold text-ink/70" title="{{ $day['label'] }}">{{ $day['label'] }}</p>
                    @endif
                    @if ($day['owner_route'])
                        <a href="{{ $day['owner_route'] }}" class="mt-1 inline-block text-[0.65rem] font-bold text-brand hover:underline">View →</a>
                    @endif
                </div>
            @endforeach
        </div>
    </x-admin.card>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Block dates" subtitle="Owner use or maintenance — prevents new bookings">
            <form method="POST" action="{{ route('admin.calendar.blocks.store') }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <x-admin.field label="From" name="start_date" required>
                    <input type="date" name="start_date" class="input w-full" required>
                </x-admin.field>
                <x-admin.field label="To" name="end_date" required>
                    <input type="date" name="end_date" class="input w-full" required>
                </x-admin.field>
                <x-admin.field label="Type" name="type" required>
                    <select name="type" class="input w-full">
                        <option value="owner">Owner use</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="other">Other</option>
                    </select>
                </x-admin.field>
                <x-admin.field label="Reason" name="reason">
                    <input type="text" name="reason" class="input w-full" placeholder="e.g. Annual AC service">
                </x-admin.field>
                <div class="sm:col-span-2">
                    <button class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Block these dates</button>
                </div>
            </form>
        </x-admin.card>

        <x-admin.card title="Current blocks">
            @forelse ($blocks as $block)
                <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                    <div>
                        <p class="text-sm font-bold text-ink">{{ $block->typeLabel() }}</p>
                        <p class="text-xs text-ink/45">{{ $block->start_date->format('j M Y') }} → {{ $block->end_date->format('j M Y') }}{{ $block->reason ? ' · '.$block->reason : '' }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.calendar.blocks.destroy', $block) }}" onsubmit="return confirm('Remove this block?')">
                        @csrf @method('DELETE')
                        <button class="icon-action is-danger"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                    </form>
                </div>
            @empty
                <x-admin.empty icon="calendar" title="No date blocks" text="Owner-use and maintenance blocks will appear here." />
            @endforelse
        </x-admin.card>
    </div>
@endsection
