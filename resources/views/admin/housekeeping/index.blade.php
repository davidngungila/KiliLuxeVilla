@extends('admin.layouts.app')

@section('title', 'Housekeeping')
@section('heading', 'Housekeeping & Cleaning')
@section('subheading', 'Turnover tasks, pool &amp; garden care, and linen tracking')

@section('actions')
    <a href="{{ route('admin.housekeeping.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New task</a>
@endsection

@section('content')
    @php $activeView = request('view', 'tasks'); @endphp
    @include('admin.partials.module-tabs')

    @if ($activeView !== 'tasks')
        @include('admin.partials.in-progress')
    @else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.stat label="Open tasks" :value="$stats['open']" icon="broom" tone="brand" />
        <x-admin.stat label="Dirty" :value="$stats['dirty']" icon="warning" tone="red" />
        <x-admin.stat label="Cleaning" :value="$stats['cleaning']" icon="sync" tone="amber" />
        <x-admin.stat label="Ready" :value="$stats['ready']" icon="check" tone="green" />
    </div>

    <x-admin.card class="mt-6" :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search title or location…" class="input w-full pl-9">
            </div>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="type" class="input w-auto">
                <option value="">All types</option>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="assigned_to" class="input w-auto">
                <option value="">Anyone</option>
                @foreach ($cleaners as $cleaner)
                    <option value="{{ $cleaner->id }}" @selected((string) ($filters['assigned_to'] ?? '') === (string) $cleaner->id)>{{ $cleaner->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.housekeeping.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($tasks->isEmpty())
            <div class="p-6"><x-admin.empty icon="broom" title="No housekeeping tasks found" text="Adjust your filters or create a new task.">
                <x-slot:actions><a href="{{ route('admin.housekeeping.create') }}" class="btn btn-green">New task</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Task</th>
                            <th class="px-5 py-3 font-bold">Type</th>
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
                                    <a href="{{ route('admin.housekeeping.show', $task) }}" class="font-bold text-ink transition hover:text-brand">{{ $task->title }}</a>
                                    @if ($task->location)
                                        <p class="text-xs text-ink/45">{{ $task->location }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $task->typeLabel() }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $task->assignee->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-ink/70">{{ $task->due_date ? $task->due_date->format('j M Y') : '—' }}</td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.housekeeping.show', $task) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.housekeeping.edit', $task) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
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

    {{-- Linen & towels tracking --}}
    <x-admin.card class="mt-6" title="Linen &amp; towels tracking" subtitle="Counts across the villa — available is computed automatically" :padding="'p-0'">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                    <tr>
                        <th class="px-5 py-3 font-bold">Item</th>
                        <th class="px-5 py-3 font-bold">Category</th>
                        <th class="px-5 py-3 text-right font-bold">Total</th>
                        <th class="px-5 py-3 text-right font-bold">In use</th>
                        <th class="px-5 py-3 text-right font-bold">Laundry</th>
                        <th class="px-5 py-3 text-right font-bold">Damaged</th>
                        <th class="px-5 py-3 text-right font-bold">Available</th>
                        <th class="px-5 py-3 text-right font-bold">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse ($linen as $item)
                        <tr class="transition hover:bg-sand/60">
                            <td class="px-5 py-3">
                                <input form="linen-{{ $item->id }}" type="text" name="name" value="{{ $item->name }}" class="input w-40 py-1.5 text-xs">
                            </td>
                            <td class="px-5 py-3">
                                <select form="linen-{{ $item->id }}" name="category" class="input w-28 py-1.5 text-xs">
                                    @foreach (['linen' => 'Linen', 'towel' => 'Towel', 'other' => 'Other'] as $value => $label)
                                        <option value="{{ $value }}" @selected($item->category === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-5 py-3 text-right"><input form="linen-{{ $item->id }}" type="number" min="0" name="total" value="{{ $item->total }}" class="input w-20 py-1.5 text-right text-xs"></td>
                            <td class="px-5 py-3 text-right"><input form="linen-{{ $item->id }}" type="number" min="0" name="in_use" value="{{ $item->in_use }}" class="input w-20 py-1.5 text-right text-xs"></td>
                            <td class="px-5 py-3 text-right"><input form="linen-{{ $item->id }}" type="number" min="0" name="in_laundry" value="{{ $item->in_laundry }}" class="input w-20 py-1.5 text-right text-xs"></td>
                            <td class="px-5 py-3 text-right"><input form="linen-{{ $item->id }}" type="number" min="0" name="damaged" value="{{ $item->damaged }}" class="input w-20 py-1.5 text-right text-xs"></td>
                            <td class="px-5 py-3 text-right font-mono text-xs font-bold {{ $item->available() > 0 ? 'text-brand' : 'text-red-600' }}">{{ $item->available() }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <form id="linen-{{ $item->id }}" method="POST" action="{{ route('admin.linen.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="notes" value="{{ $item->notes }}">
                                    </form>
                                    <button form="linen-{{ $item->id }}" type="submit" class="icon-action" title="Save"><x-admin.icon name="check" class="h-4 w-4" /></button>
                                    <form method="POST" action="{{ route('admin.linen.destroy', $item) }}" onsubmit="return confirm('Delete this linen item?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-6"><x-admin.empty icon="box" title="No linen items tracked" text="Add your first item below." /></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <form method="POST" action="{{ route('admin.linen.store') }}" class="flex flex-wrap items-end gap-3 border-t border-black/5 px-5 py-4">
            @csrf
            <x-admin.field label="Item" name="name" required>
                <input type="text" name="name" class="input w-40" placeholder="e.g. Bath towels">
            </x-admin.field>
            <x-admin.field label="Category">
                <select name="category" class="input w-28">
                    @foreach (['linen' => 'Linen', 'towel' => 'Towel', 'other' => 'Other'] as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </x-admin.field>
            <x-admin.field label="Total"><input type="number" min="0" name="total" value="0" class="input w-20"></x-admin.field>
            <x-admin.field label="In use"><input type="number" min="0" name="in_use" value="0" class="input w-20"></x-admin.field>
            <x-admin.field label="Laundry"><input type="number" min="0" name="in_laundry" value="0" class="input w-20"></x-admin.field>
            <x-admin.field label="Damaged"><input type="number" min="0" name="damaged" value="0" class="input w-20"></x-admin.field>
            <button type="submit" class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Add item</button>
        </form>
    </x-admin.card>
    @endif
@endsection
