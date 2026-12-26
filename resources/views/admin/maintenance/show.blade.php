@extends('admin.layouts.app')

@section('title', 'Task · '.$task->title)
@section('heading', $task->title)
@section('subheading', $task->categoryLabel().($task->location ? ' · '.$task->location : ''))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Issue details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Category</p>
                        <p class="mt-1"><span class="chip">{{ $task->categoryLabel() }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Status</p>
                        <p class="mt-1"><x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Priority</p>
                        <p class="mt-1"><x-admin.badge :tone="$task->priorityTone()">{{ ucfirst($task->priority) }}</x-admin.badge></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Assigned to</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->assignee->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Supplier</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->supplier->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Due date</p>
                        <p class="mt-1 font-bold {{ $task->isOverdue() ? 'text-red-600' : 'text-ink' }}">
                            {{ $task->due_date ? $task->due_date->format('j M Y') : '—' }}
                            @if ($task->isOverdue())<span class="ml-1 text-xs font-bold text-red-600">Overdue</span>@endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Scheduled for</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->scheduled_date ? $task->scheduled_date->format('j M Y') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Resolved</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->resolved_at ? $task->resolved_at->format('j M Y H:i') : '—' }}</p>
                    </div>
                </div>

                @if ($task->description)
                    <div class="mt-4 rounded-xl bg-sand p-3">
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Description</p>
                        <p class="mt-1 text-sm text-ink/70">{{ $task->description }}</p>
                    </div>
                @endif

                @if ($task->photos)
                    <div class="mt-4 grid grid-cols-3 gap-2">
                        @foreach ($task->photos as $photo)
                            <a href="{{ asset('storage/'.$photo) }}" target="_blank" class="block overflow-hidden rounded-lg border border-black/10">
                                <img src="{{ asset('storage/'.$photo) }}" alt="Maintenance photo" class="h-24 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @endif

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.maintenance.edit', $task) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                    <a href="{{ route('admin.maintenance.index') }}" class="btn btn-outline"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All tasks</a>
                </div>
            </x-admin.card>

            <x-admin.card title="Activity">
                <div x-data="{ tab: 'logs' }">
                    <div class="mb-4 flex gap-1 rounded-xl border border-black/10 p-1">
                        <button type="button" @click="tab='logs'" class="flex-1 rounded-lg px-3 py-1.5 text-xs font-bold" :class="tab==='logs' ? 'bg-brand text-white' : 'text-ink/60'">Repair log</button>
                        <button type="button" @click="tab='history'" class="flex-1 rounded-lg px-3 py-1.5 text-xs font-bold" :class="tab==='history' ? 'bg-brand text-white' : 'text-ink/60'">Asset history</button>
                    </div>

                    <div x-show="tab==='logs'">
                        <form method="POST" action="{{ route('admin.maintenance.logs.store', $task) }}" class="mb-5 space-y-3 rounded-xl bg-sand p-4">
                            @csrf
                            <div class="grid gap-3 sm:grid-cols-2">
                                <x-admin.field label="Action" name="action" required>
                                    <input type="text" name="action" class="input w-full" placeholder="e.g. Replaced pump seal" required>
                                </x-admin.field>
                                <x-admin.field label="Cost" name="cost">
                                    <input type="number" step="0.01" min="0" name="cost" class="input w-full" placeholder="0.00">
                                </x-admin.field>
                            </div>
                            <x-admin.field label="Note" name="note">
                                <textarea name="note" rows="2" class="input w-full" placeholder="Optional details"></textarea>
                            </x-admin.field>
                            <button type="submit" class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Add log entry</button>
                        </form>

                        @forelse ($task->logs as $log)
                            <div class="flex items-start justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                                <div>
                                    <p class="text-sm font-bold text-ink">{{ $log->action }}</p>
                                    @if ($log->note)
                                        <p class="text-sm text-ink/60">{{ $log->note }}</p>
                                    @endif
                                    <p class="text-xs text-ink/45">{{ $log->created_at->format('j M Y H:i') }}{{ $log->user ? ' · '.$log->user->name : '' }}</p>
                                </div>
                                @if ((float) $log->cost > 0)
                                    <span class="font-mono text-sm font-bold text-ink">{{ money($log->cost) }}</span>
                                @endif
                            </div>
                        @empty
                            <x-admin.empty icon="clipboard" title="No repair log entries yet" text="Add the first entry above." />
                        @endforelse
                    </div>

                    <div x-show="tab==='history'" x-cloak>
                        @if ($task->asset)
                            <p class="mb-3 text-sm text-ink/60">Previous maintenance for <span class="font-bold text-ink">{{ $task->asset->name }}</span>.</p>
                        @endif
                        @forelse ($assetHistory as $entry)
                            <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                                <div>
                                    <a href="{{ route('admin.maintenance.show', $entry) }}" class="text-sm font-bold text-ink transition hover:text-brand">{{ $entry->title }}</a>
                                    <p class="text-xs text-ink/45">{{ $entry->categoryLabel() }}{{ $entry->resolved_at ? ' · resolved '.$entry->resolved_at->format('j M Y') : '' }}</p>
                                </div>
                                <x-admin.badge :tone="$entry->statusTone()">{{ $entry->statusLabel() }}</x-admin.badge>
                            </div>
                        @empty
                            <x-admin.empty icon="wrench" title="No related history" text="No other maintenance recorded for this asset." />
                        @endforelse
                    </div>
                </div>
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Costs">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Estimated</dt><dd class="font-bold">{{ money($task->estimated_cost) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Actual</dt><dd class="font-bold">{{ money($task->actual_cost) }}</dd></div>
                    <div class="flex justify-between border-t border-black/5 pt-2">
                        <dt class="font-bold">Variance</dt>
                        @php $variance = (float) $task->actual_cost - (float) $task->estimated_cost; @endphp
                        <dd class="font-bold {{ $variance > 0 ? 'text-red-600' : 'text-brand' }}">{{ money($variance) }}</dd>
                    </div>
                </dl>
            </x-admin.card>

            @if ($task->asset)
                <x-admin.card title="Asset">
                    <p class="font-bold text-ink">{{ $task->asset->name }}</p>
                    <p class="text-xs text-ink/45">{{ $task->asset->categoryLabel() }}{{ $task->asset->location ? ' · '.$task->asset->location : '' }}</p>
                    <p class="mt-2"><x-admin.badge :tone="$task->asset->conditionTone()">{{ $task->asset->conditionLabel() }}</x-admin.badge></p>
                </x-admin.card>
            @endif

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.maintenance.destroy', $task) }}" onsubmit="return confirm('Delete this maintenance task?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete task</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
