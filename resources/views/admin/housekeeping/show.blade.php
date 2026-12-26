@extends('admin.layouts.app')

@section('title', 'Task · '.$task->title)
@section('heading', $task->title)
@section('subheading', $task->typeLabel().($task->location ? ' · '.$task->location : ''))

@section('content')
    @php $priorityTone = ['low' => 'slate', 'medium' => 'blue', 'high' => 'amber', 'urgent' => 'red'][$task->priority] ?? 'ink'; @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Task summary">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Type</p>
                        <p class="mt-1"><span class="chip">{{ $task->typeLabel() }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Status</p>
                        <p class="mt-1"><x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Assigned to</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->assignee->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Due date</p>
                        <p class="mt-1 font-bold text-ink">{{ $task->due_date ? $task->due_date->format('j M Y') : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Priority</p>
                        <p class="mt-1"><x-admin.badge :tone="$priorityTone">{{ ucfirst($task->priority) }}</x-admin.badge></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Reservation</p>
                        @if ($task->reservation)
                            <a href="{{ route('admin.reservations.show', $task->reservation) }}" class="mt-1 block font-bold text-brand hover:underline">{{ $task->reservation->reference }} · {{ $task->reservation->guest_name }}</a>
                        @else
                            <p class="mt-1 font-bold text-ink">—</p>
                        @endif
                    </div>
                </div>

                @if ($task->notes)
                    <div class="mt-4 rounded-xl bg-sand p-3">
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Notes</p>
                        <p class="mt-1 text-sm text-ink/70">{{ $task->notes }}</p>
                    </div>
                @endif

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.housekeeping.edit', $task) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                    <a href="{{ route('admin.housekeeping.index') }}" class="btn btn-outline"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All tasks</a>
                </div>
            </x-admin.card>

            <x-admin.card title="Update task">
                <form method="POST" action="{{ route('admin.housekeeping.status', $task) }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf

                    <div x-data="{ tab: 'checklist' }">
                        <div class="mb-4 flex gap-1 rounded-xl border border-black/10 p-1">
                            <button type="button" @click="tab='checklist'" class="flex-1 rounded-lg px-3 py-1.5 text-xs font-bold" :class="tab==='checklist' ? 'bg-brand text-white' : 'text-ink/60'">Checklist</button>
                            <button type="button" @click="tab='photos'" class="flex-1 rounded-lg px-3 py-1.5 text-xs font-bold" :class="tab==='photos' ? 'bg-brand text-white' : 'text-ink/60'">Photo proof</button>
                        </div>

                        <div x-show="tab==='checklist'" class="grid gap-3 sm:grid-cols-2">
                            @foreach ($checklist as $key => $done)
                                <label class="flex items-start gap-3 rounded-xl border border-black/10 p-3">
                                    <input type="checkbox" name="checklist[{{ $key }}]" value="1" class="mt-0.5 h-4 w-4 rounded border-black/20" @checked($done)>
                                    <span>
                                        <span class="block text-sm font-bold text-ink">{{ ucfirst($key) }}</span>
                                        <span class="block text-xs text-ink/45">{{ implode(', ', $defaultChecklist[$key] ?? []) }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div x-show="tab==='photos'" x-cloak>
                            <input type="file" name="photos[]" accept="image/*" multiple class="input w-full">
                            <p class="mt-1 text-xs text-ink/45">Upload photos as proof of completion.</p>
                            @if ($task->photos)
                                <div class="mt-3 grid grid-cols-3 gap-2">
                                    @foreach ($task->photos as $photo)
                                        <a href="{{ asset('storage/'.$photo) }}" target="_blank" class="block overflow-hidden rounded-lg border border-black/10">
                                            <img src="{{ asset('storage/'.$photo) }}" alt="Proof photo" class="h-24 w-full object-cover">
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-end gap-3 border-t border-black/5 pt-4">
                        <div class="min-w-[12rem] flex-1">
                            <label class="mb-1.5 block text-sm font-bold text-ink">Status</label>
                            <select name="status" class="input w-full">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($task->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save update</button>
                    </div>
                </form>
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Completion history">
                <ol class="relative space-y-4 border-l border-black/10 pl-5">
                    <li class="relative">
                        <span class="absolute -left-[1.65rem] top-1 h-2.5 w-2.5 rounded-full bg-brand"></span>
                        <p class="text-sm font-bold text-ink">Created</p>
                        <p class="text-xs text-ink/45">{{ $task->created_at->format('j M Y H:i') }}</p>
                    </li>
                    @if ($task->started_at)
                        <li class="relative">
                            <span class="absolute -left-[1.65rem] top-1 h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                            <p class="text-sm font-bold text-ink">Cleaning started</p>
                            <p class="text-xs text-ink/45">{{ $task->started_at->format('j M Y H:i') }}</p>
                        </li>
                    @endif
                    @if ($task->completed_at)
                        <li class="relative">
                            <span class="absolute -left-[1.65rem] top-1 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <p class="text-sm font-bold text-ink">Completed</p>
                            <p class="text-xs text-ink/45">{{ $task->completed_at->format('j M Y H:i') }}</p>
                        </li>
                    @endif
                </ol>
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.housekeeping.destroy', $task) }}" onsubmit="return confirm('Delete this housekeeping task?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete task</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
