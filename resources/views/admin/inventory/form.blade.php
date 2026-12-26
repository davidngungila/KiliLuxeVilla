@extends('admin.layouts.app')

@php
    $isEdit = $item->exists;
    $action = $isEdit ? route('admin.inventory.update', $item) : route('admin.inventory.store');
@endphp

@section('title', $isEdit ? 'Edit item' : 'New inventory item')
@section('heading', $isEdit ? 'Edit item · '.$item->name : 'New inventory item')
@section('subheading', 'Track consumables and stock levels')

@section('back')
    <a href="{{ route('admin.inventory.index') }}" class="btn btn-green btn-sm">← All inventory</a>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <x-admin.card title="Item details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $item->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Category" name="category" required>
                        <select name="category" class="input w-full">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $item->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Unit" name="unit" hint="e.g. piece, litre, box">
                        <input type="text" name="unit" value="{{ old('unit', $item->unit) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Supplier" name="supplier_id">
                        <select name="supplier_id" class="input w-full">
                            <option value="">— none —</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $item->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Quantity on hand" name="quantity">
                        <input type="number" step="0.01" min="0" name="quantity" value="{{ old('quantity', $item->quantity) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Reorder level" name="reorder_level" hint="Alert when stock drops to this level.">
                        <input type="number" step="0.01" min="0" name="reorder_level" value="{{ old('reorder_level', $item->reorder_level) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Unit cost" name="unit_cost">
                        <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', $item->unit_cost) }}" class="input w-full">
                    </x-admin.field>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $item->notes) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create item' }}</button>
                    <a href="{{ $isEdit ? route('admin.inventory.show', $item) : route('admin.inventory.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </form>
    </div>
@endsection
