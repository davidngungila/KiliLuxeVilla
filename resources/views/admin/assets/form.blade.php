@extends('admin.layouts.app')

@php
    $isEdit = $asset->exists;
    $action = $isEdit ? route('admin.assets.update', $asset) : route('admin.assets.store');
@endphp

@section('title', $isEdit ? 'Edit asset' : 'New asset')
@section('heading', $isEdit ? 'Edit asset · '.$asset->name : 'New asset')
@section('subheading', 'Register furniture, appliances and equipment')

@section('back')
    <a href="{{ route('admin.assets.index') }}" class="btn btn-green btn-sm">← All assets</a>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <x-admin.card title="Asset details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $asset->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Tag / serial" name="tag" hint="Unique identifier for this asset.">
                        <input type="text" name="tag" value="{{ old('tag', $asset->tag) }}" class="input w-full" placeholder="e.g. KLV-FR-001">
                    </x-admin.field>
                    <x-admin.field label="Category" name="category" required>
                        <select name="category" class="input w-full">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $asset->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Condition" name="condition" required>
                        <select name="condition" class="input w-full">
                            @foreach ($conditions as $key => $label)
                                <option value="{{ $key }}" @selected(old('condition', $asset->condition) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Location" name="location" hint="Room or area.">
                        <input type="text" name="location" value="{{ old('location', $asset->location) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Supplier" name="supplier_id">
                        <select name="supplier_id" class="input w-full">
                            <option value="">— none —</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $asset->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Purchase cost" name="purchase_cost">
                        <input type="number" step="0.01" min="0" name="purchase_cost" value="{{ old('purchase_cost', $asset->purchase_cost) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Purchased on" name="purchased_on">
                        <input type="date" name="purchased_on" value="{{ old('purchased_on', optional($asset->purchased_on)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Warranty until" name="warranty_until">
                        <input type="date" name="warranty_until" value="{{ old('warranty_until', optional($asset->warranty_until)->format('Y-m-d')) }}" class="input w-full">
                    </x-admin.field>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $asset->notes) }}</textarea>
                    </x-admin.field>
                </div>
                <label class="mt-4 flex items-center gap-3 text-sm font-bold">
                    <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $asset->active ?? true))>
                    Active
                </label>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create asset' }}</button>
                    <a href="{{ $isEdit ? route('admin.assets.show', $asset) : route('admin.assets.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </form>
    </div>
@endsection
