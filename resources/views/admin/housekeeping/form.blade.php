@extends('admin.layouts.app')

@php
    $isEdit = $task->exists;
    $action = $isEdit ? route('admin.housekeeping.update', $task) : route('admin.housekeeping.store');
    $current = old('checklist', $task->checklist ?? array_fill_keys(array_keys($defaultChecklist), false));
@endphp

@section('title', $isEdit ? 'Edit task' : 'New task')
@section('heading', $isEdit ? 'Edit housekeeping task' : 'New housekeeping task')
@section('subheading', 'Turnover, pool, garden and laundry duties')

@section('back')
    <a href="{{ route('admin.housekeeping.index') }}" class="btn btn-green btn-sm">← All housekeeping</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Task details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Title" name="title" required>
                        <input type="text" name="title" value="{{ old('title', $task->title) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Location" name="location" hint="Room or area, e.g. Master suite.">
                        <input type="text" name="location" value="{{ old('location', $task->location) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Type" name="type" required>
                        <select name="type" class="input w-full">
                            @foreach ($types as $key => $label)
                                <option value="{{ $key }}" @selected(old('type', $task->type) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Priority" name="priority" required>
                        <select name="priority" class="input w-full">
                            @foreach ($priorities as $key => $label)
                                <option value="{{ $key }}" @selected(old('priority', $task->priority) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Status" name="status" required>
                        <select name="status" class="input w-full">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $task->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Due date" name="due_date">
                        <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Assign to" name="assigned_to">
                        <select name="assigned_to" class="input w-full">
                            <option value="">— Unassigned —</option>
                            @foreach ($cleaners as $cleaner)
                                <option value="{{ $cleaner->id }}" @selected(old('assigned_to', $task->assigned_to) == $cleaner->id)>{{ $cleaner->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Linked reservation" name="reservation_id" hint="Optional — for turnover tasks.">
                        <select name="reservation_id" class="input w-full">
                            <option value="">— None —</option>
                            @foreach ($reservations as $reservation)
                                <option value="{{ $reservation->id }}" @selected(old('reservation_id', $task->reservation_id) == $reservation->id)>{{ $reservation->reference }} · {{ $reservation->guest_name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                </div>

                <div class="mt-4">
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $task->notes) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Checklist" subtitle="Tick the areas covered by this task">
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($defaultChecklist as $key => $items)
                        <label class="flex items-start gap-3 rounded-xl border border-black/10 p-3">
                            <input type="checkbox" name="checklist[{{ $key }}]" value="1" class="mt-0.5 h-4 w-4 rounded border-black/20" @checked(! empty($current[$key]))>
                            <span>
                                <span class="block text-sm font-bold text-ink">{{ ucfirst($key) }}</span>
                                <span class="block text-xs text-ink/45">{{ implode(', ', $items) }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create task' }}</button>
                    <a href="{{ $isEdit ? route('admin.housekeeping.show', $task) : route('admin.housekeeping.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
