@extends('admin.layouts.app')

@php
    $isEdit = $task->exists;
    $action = $isEdit ? route('admin.maintenance.update', $task) : route('admin.maintenance.store');
@endphp

@section('title', $isEdit ? 'Edit task' : 'New task')
@section('heading', $isEdit ? 'Edit maintenance task' : 'New maintenance task')
@section('subheading', 'Report an issue or schedule preventive service')

@section('back')
    <a href="{{ route('admin.maintenance.index') }}" class="btn btn-green btn-sm">← All maintenance</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Task details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Title" name="title" required>
                        <input type="text" name="title" value="{{ old('title', $task->title) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Location" name="location" hint="Where the issue is.">
                        <input type="text" name="location" value="{{ old('location', $task->location) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Category" name="category" required>
                        <select name="category" class="input w-full">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $task->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Linked asset" name="asset_id" hint="Optional.">
                        <select name="asset_id" class="input w-full">
                            <option value="">— None —</option>
                            @foreach ($assets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('asset_id', $task->asset_id) == $asset->id)>{{ $asset->name }}{{ $asset->tag ? ' · '.$asset->tag : '' }}</option>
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
                    <x-admin.field label="Assigned to" name="assigned_to">
                        <select name="assigned_to" class="input w-full">
                            <option value="">— Unassigned —</option>
                            @foreach ($technicians as $technician)
                                <option value="{{ $technician->id }}" @selected(old('assigned_to', $task->assigned_to) == $technician->id)>{{ $technician->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Supplier" name="supplier_id">
                        <select name="supplier_id" class="input w-full">
                            <option value="">— None —</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $task->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                </div>

                <div class="mt-4 grid gap-4">
                    <x-admin.field label="Description" name="description">
                        <textarea name="description" rows="3" class="input w-full">{{ old('description', $task->description) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Costs &amp; schedule">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Estimated cost" name="estimated_cost">
                        <input type="number" step="0.01" min="0" name="estimated_cost" value="{{ old('estimated_cost', $task->estimated_cost ?? 0) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Actual cost" name="actual_cost">
                        <input type="number" step="0.01" min="0" name="actual_cost" value="{{ old('actual_cost', $task->actual_cost ?? 0) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Scheduled date" name="scheduled_date" hint="For preventive service.">
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date', optional($task->scheduled_date)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Due date" name="due_date" hint="Deadline for the repair.">
                        <input type="date" name="due_date" value="{{ old('due_date', optional($task->due_date)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                </div>

                <label class="mt-4 flex items-center gap-3 text-sm font-bold">
                    <input type="checkbox" name="scheduled" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('scheduled', $task->scheduled))>
                    This is scheduled / preventive maintenance
                </label>
            </x-admin.card>

            <x-admin.card title="Photos">
                <input type="file" name="photos[]" accept="image/*" multiple class="input w-full">
                <p class="mt-1 text-xs text-ink/45">Attach photos of the issue or completed work (max 5&nbsp;MB each).</p>
                @if ($task->photos)
                    <div class="mt-3 grid grid-cols-3 gap-2">
                        @foreach ($task->photos as $photo)
                            <a href="{{ asset('storage/'.$photo) }}" target="_blank" class="block overflow-hidden rounded-lg border border-black/10">
                                <img src="{{ asset('storage/'.$photo) }}" alt="Maintenance photo" class="h-24 w-full object-cover">
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create task' }}</button>
                    <a href="{{ $isEdit ? route('admin.maintenance.show', $task) : route('admin.maintenance.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
