@extends('admin.layouts.app')

@php
    $isEdit = $staff->exists;
    $action = $isEdit ? route('admin.staff.update', $staff) : route('admin.staff.store');
@endphp

@section('title', $isEdit ? 'Edit staff' : 'New staff')
@section('heading', $isEdit ? 'Edit · '.$staff->name : 'New staff member')
@section('subheading', 'Profile, role and access')

@section('back')
    <a href="{{ route('admin.staff.index') }}" class="btn btn-green btn-sm">← All staff</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" class="space-y-6">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="space-y-6">
            <x-admin.card title="Profile">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Full name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $staff->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Position / title" name="position">
                        <input type="text" name="position" value="{{ old('position', $staff->position) }}" class="input w-full" placeholder="e.g. Head housekeeper">
                    </x-admin.field>
                    <x-admin.field label="Email" name="email" required>
                        <input type="email" name="email" value="{{ old('email', $staff->email) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Phone" name="phone">
                        <input type="text" name="phone" value="{{ old('phone', $staff->phone) }}" class="input w-full">
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card title="Security">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Password" name="password" :required="! $isEdit" :hint="$isEdit ? 'Leave blank to keep the current password.' : 'At least 8 characters.'">
                        <input type="password" name="password" class="input w-full" autocomplete="new-password" @required(! $isEdit)>
                    </x-admin.field>
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Role & access">
                <x-admin.field label="Role" name="role" required>
                    <select name="role" class="input w-full">
                        @foreach ($roles as $key => $label)
                            <option value="{{ $key }}" @selected(old('role', $staff->role) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-admin.field>

                <div class="mt-4 space-y-3">
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $staff->active ?? true))>
                        Active account
                    </label>
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="is_admin" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('is_admin', $staff->is_admin))>
                        Administrator (full access)
                    </label>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green flex-1"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Add staff' }}</button>
                    <a href="{{ $isEdit ? route('admin.staff.show', $staff) : route('admin.staff.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
        </div>
    </form>
@endsection
