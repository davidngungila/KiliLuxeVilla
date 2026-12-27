@extends('admin.layouts.app')

@section('title', 'Maintenance')
@section('heading', 'Maintenance &amp; Issue Tracking')
@section('subheading', 'Repairs, preventive service and supplier costs')

@section('actions')
    <a href="{{ route('admin.maintenance.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New task</a>
@endsection

@section('content')
    @php $activeView = request('view', 'requests'); @endphp
    @include('admin.partials.module-tabs')

    @if ($activeView !== 'requests')
        @include('admin.partials.in-progress')
    @else
    <div class="grid gap-4 sm:grid-cols-2">
        <x-admin.stat label="Overdue" :value="$overdue" icon="warning" tone="red" hint="Past due and not yet resolved" />
        <x-admin.stat label="Scheduled · next 30 days" :value="$upcoming" icon="calendar" tone="amber" hint="Preventive service coming up" />
    </div>

    @if ($overdue > 0)
        <div class="mt-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <x-admin.icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>{{ $overdue }} task(s) are past their due date. Review and resolve them to keep the villa guest-ready.</p>
        </div>
    @endif

    <x-admin.card class="mt-6" :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="category" class="input w-auto">
                <option value="">All categories</option>
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="priority" class="input w-auto">
                <option value="">All priorities</option>
                @foreach ($priorities as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['priority'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.maintenance.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($tasks->isEmpty())
            <div class="p-6"><x-admin.empty icon="wrench" title="No maintenance tasks found" text="Adjust your filters or report a new issue.">
                <x-slot:actions><a href="{{ route('admin.maintenance.create') }}" class="btn btn-green">New task</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Issue</th>
                            <th class="px-5 py-3 font-bold">Category</th>
                            <th class="px-5 py-3 font-bold">Priority</th>
                            <th class="px-5 py-3 font-bold">Assigned</th>
                            <th class="px-5 py-3 font-bold">Due</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($tasks as $task)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.maintenance.show', $task) }}" class="font-bold text-ink transition hover:text-brand">{{ $task->title }}</a>
                                    @if ($task->location)
                                        <p class="text-xs text-ink/45">{{ $task->location }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $task->categoryLabel() }}</span></td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$task->priorityTone()">{{ ucfirst($task->priority) }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-ink/70">{{ $task->assignee->name ?? $task->supplier->name ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($task->due_date)
                                        <span class="{{ $task->isOverdue() ? 'font-bold text-red-600' : 'text-ink/70' }}">{{ $task->due_date->format('j M Y') }}</span>
                                        @if ($task->isOverdue())<span class="block text-xs font-bold text-red-600">Overdue</span>@endif
                                    @else
                                        <span class="text-ink/70">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.maintenance.show', $task) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.maintenance.edit', $task) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $tasks->links() }}</div>
        @endif
    </x-admin.card>

    {{-- Scheduled / preventive maintenance --}}
    <x-admin.card class="mt-6" title="Scheduled maintenance" subtitle="AC service, pool pump, water tank, generator &amp; more" :padding="'p-0'">
        @if ($scheduled->isEmpty())
            <div class="p-6"><x-admin.empty icon="calendar" title="Nothing scheduled" text="Create a task and tick “Scheduled” to plan preventive maintenance." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Task</th>
                            <th class="px-5 py-3 font-bold">Category</th>
                            <th class="px-5 py-3 font-bold">Location</th>
                            <th class="px-5 py-3 font-bold">Scheduled for</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($scheduled as $task)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3"><a href="{{ route('admin.maintenance.show', $task) }}" class="font-bold text-ink transition hover:text-brand">{{ $task->title }}</a></td>
                                <td class="px-5 py-3"><span class="chip">{{ $task->categoryLabel() }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $task->location ?: '—' }}</td>
                                <td class="px-5 py-3 text-ink/70">{{ $task->scheduled_date ? $task->scheduled_date->format('j M Y') : '—' }}</td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.maintenance.show', $task) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>
    @endif
@endsection
