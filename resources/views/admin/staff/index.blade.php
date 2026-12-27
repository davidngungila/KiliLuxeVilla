@extends('admin.layouts.app')

@section('title', 'Staff & roles')
@section('heading', 'Staff & roles')
@section('subheading', 'Team members, roles and module permissions')

@section('actions')
    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> Add staff</a>
@endsection

@section('content')
    @php $activeView = request('view', 'staff'); @endphp
    @include('admin.partials.module-tabs')

    @if ($activeView !== 'staff')
        @include('admin.partials.in-progress')
    @else
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone…" class="input w-full pl-9">
            </div>
            <select name="role" class="input w-auto">
                <option value="">All roles</option>
                @foreach ($roles as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['role'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="active" class="input w-auto">
                <option value="">All statuses</option>
                <option value="1" @selected(($filters['active'] ?? '') === '1')>Active</option>
                <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactive</option>
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.staff.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($staff->isEmpty())
            <div class="p-6"><x-admin.empty icon="user" title="No staff found" text="Adjust your filters or add a team member.">
                <x-slot:actions><a href="{{ route('admin.staff.create') }}" class="btn btn-green">Add staff</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Staff</th>
                            <th class="px-5 py-3 font-bold">Role</th>
                            <th class="px-5 py-3 font-bold">Contact</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Attendance</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($staff as $member)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-brand/10 font-display text-sm font-bold text-brand">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                        <span>
                                            <a href="{{ route('admin.staff.show', $member) }}" class="block font-bold text-ink hover:text-brand">{{ $member->name }}</a>
                                            <span class="block text-xs text-ink/45">{{ $member->position ?: '—' }}</span>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-5 py-3"><x-admin.badge tone="brand">{{ $member->roleLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-ink/70">
                                    <p>{{ $member->email }}</p>
                                    <p class="text-xs text-ink/45">{{ $member->phone ?: '—' }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    @if ($member->active)
                                        <x-admin.badge tone="green">Active</x-admin.badge>
                                    @else
                                        <x-admin.badge tone="slate">Inactive</x-admin.badge>
                                    @endif
                                    @if ($member->is_admin)
                                        <span class="ml-1 text-[0.62rem] font-bold uppercase tracking-wide text-gold-dark">Admin</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right font-mono text-xs text-ink/70">{{ (int) $member->attendance_count }} records</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.staff.show', $member) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.staff.edit', $member) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        @if (auth()->id() !== $member->id)
                                            <form method="POST" action="{{ route('admin.staff.destroy', $member) }}" onsubmit="return confirm('Remove {{ $member->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $staff->links() }}</div>
        @endif
    </x-admin.card>
    @endif
@endsection
