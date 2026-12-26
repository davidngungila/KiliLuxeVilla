@extends('admin.layouts.app')

@php
    $isEdit = $supplier->exists;
    $action = $isEdit ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store');
@endphp

@section('title', $isEdit ? 'Edit supplier' : 'New supplier')
@section('heading', $isEdit ? 'Edit supplier · '.$supplier->name : 'New supplier')
@section('subheading', 'Vendor and service provider details')

@section('back')
    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-green btn-sm">← All suppliers</a>
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <form method="POST" action="{{ $action }}" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <x-admin.card title="Supplier details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $supplier->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Category" name="category" hint="e.g. supplies, maintenance, utility">
                        <input type="text" name="category" value="{{ old('category', $supplier->category) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Contact name" name="contact_name">
                        <input type="text" name="contact_name" value="{{ old('contact_name', $supplier->contact_name) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Phone" name="phone">
                        <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Email" name="email">
                        <input type="email" name="email" value="{{ old('email', $supplier->email) }}" class="input w-full">
                    </x-admin.field>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Address" name="address">
                        <textarea name="address" rows="2" class="input w-full">{{ old('address', $supplier->address) }}</textarea>
                    </x-admin.field>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $supplier->notes) }}</textarea>
                    </x-admin.field>
                </div>
                <label class="mt-4 flex items-center gap-3 text-sm font-bold">
                    <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $supplier->active ?? true))>
                    Active
                </label>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create supplier' }}</button>
                    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </form>
    </div>
@endsection
