@extends('admin.layouts.app')

@php
    $isEdit = $user->exists;
    $action = $isEdit ? route('admin.users.update', $user) : route('admin.users.store');
@endphp

@section('title', $isEdit ? 'Edit user' : 'New user')
@section('heading', $isEdit ? 'Edit user · '.$user->name : 'New user')
@section('subheading', 'Staff account, role and access')

@section('back')
    <a href="{{ route('admin.users.index') }}" class="btn btn-green btn-sm">← All users</a>
@endsection

@section('content')
    <div class="mx-auto max-w-2xl">
        <form method="POST" action="{{ $action }}" class="rounded-2xl border border-black/5 bg-white p-6 shadow-soft sm:p-8">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Full name" name="name" required>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Email" name="email" required>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Phone" name="phone">
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Position" name="position">
                        <input type="text" name="position" value="{{ old('position', $user->position) }}" class="input w-full" placeholder="e.g. Front desk">
                    </x-admin.field>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Role" name="role" required>
                        <select name="role" class="input w-full">
                            @foreach ($roles as $val => $lab)
                                <option value="{{ $val }}" @selected(old('role', $user->role) === $val)>{{ $lab }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Password" name="password" :hint="$isEdit ? 'Leave blank to keep the current password.' : 'At least 8 characters.'" :required="! $isEdit">
                        <input type="password" name="password" class="input w-full" autocomplete="new-password">
                    </x-admin.field>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $isEdit ? $user->active : true))>
                        Active (can sign in)
                    </label>
                    <label class="flex items-center gap-3 text-sm font-bold">
                        <input type="checkbox" name="is_admin" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('is_admin', $user->is_admin))>
                        Administrator
                    </label>
                </div>
            </div>

            <div class="mt-7 flex items-center gap-3">
                <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Create user' }}</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-ink-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
