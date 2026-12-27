@extends('admin.layouts.app')

@php
    $modules = $roleModules[$user->role] ?? [];
    $isSelf = $user->id === auth()->id();
@endphp

@section('title', 'User · '.$user->name)
@section('heading', $user->name)
@section('subheading', $user->roleLabel().($user->position ? ' · '.$user->position : ''))

@section('back')
    <a href="{{ route('admin.users.index') }}" class="btn btn-green btn-sm">← All users</a>
@endsection

@section('actions')
    <a href="{{ route('admin.users.edit', $user) }}" data-no-modal class="btn btn-primary"><x-admin.icon name="edit" class="h-4 w-4" /> Edit user</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Account">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Full name</p>
                        <p class="mt-1 font-bold text-ink">{{ $user->name }}{{ $isSelf ? ' (you)' : '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Email</p>
                        <p class="mt-1 font-bold text-ink">{{ $user->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Phone</p>
                        <p class="mt-1 font-bold text-ink">{{ $user->phone ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Position</p>
                        <p class="mt-1 font-bold text-ink">{{ $user->position ?: '—' }}</p>
                    </div>
                </div>
            </x-admin.card>

            <x-admin.card title="Module access" :subtitle="'Granted by the '.$user->roleLabel().' role'">
                @if (in_array('*', $modules, true))
                    <p class="text-sm text-ink/60">Full access to every module.</p>
                @else
                    <div class="flex flex-wrap gap-1">
                        @forelse ($modules as $module)
                            <span class="chip text-[0.68rem]">{{ ucfirst($module) }}</span>
                        @empty
                            <span class="text-sm text-ink/35">No modules assigned.</span>
                        @endforelse
                    </div>
                @endif
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Status">
                <div class="flex flex-wrap gap-2">
                    <x-admin.badge tone="purple">{{ $user->roleLabel() }}</x-admin.badge>
                    @if ($user->active)
                        <x-admin.badge tone="green">Active</x-admin.badge>
                    @else
                        <x-admin.badge tone="slate">Inactive</x-admin.badge>
                    @endif
                    @if ($user->is_admin)
                        <x-admin.badge tone="amber">Administrator</x-admin.badge>
                    @endif
                </div>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-ink/50">Last login</dt>
                        <dd class="font-bold text-ink">{{ $user->last_login_at ? $user->last_login_at->format('j M Y H:i') : '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-ink/50">Added</dt>
                        <dd class="font-bold text-ink">{{ $user->created_at->format('j M Y') }}</dd>
                    </div>
                </dl>
            </x-admin.card>

            @unless ($isSelf)
                <x-admin.card title="Danger zone">
                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Remove this user?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Remove user</button>
                    </form>
                </x-admin.card>
            @endunless
        </div>
    </div>
@endsection
