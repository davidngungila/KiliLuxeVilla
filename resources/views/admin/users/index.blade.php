@extends('admin.layouts.app')

@section('title', 'Users')
@section('heading', 'Users & security')
@section('subheading', 'Staff accounts and their module access')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="max-w-2xl text-sm text-ink/55">Every account carries a role that gates its MIS modules. Owners have full access; other roles are limited to the modules listed below.</p>
        <a href="{{ route('admin.users.create') }}" class="btn btn-gold"><x-admin.icon name="plus" class="h-4 w-4" /> New user</a>
    </div>

    <x-admin.card title="Role access" subtitle="Module permissions by role">
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($roles as $key => $label)
                @php $modules = $roleModules[$key] ?? []; @endphp
                <div class="rounded-xl border border-black/5 bg-sand/50 p-3">
                    <p class="text-sm font-bold text-ink">{{ $label }}</p>
                    @if (in_array('*', $modules, true))
                        <p class="mt-1 text-xs text-ink/50">Full access to every module.</p>
                    @else
                        <div class="mt-2 flex flex-wrap gap-1">
                            @forelse ($modules as $module)
                                <span class="chip text-[0.68rem]">{{ ucfirst($module) }}</span>
                            @empty
                                <span class="text-xs text-ink/35">No modules assigned.</span>
                            @endforelse
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        <p class="mt-4 flex items-start gap-2 text-xs text-ink/50">
            <x-admin.icon name="warning" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" />
            Accountants are restricted to the finance modules (invoices, payments, expenses, reports) as a read-only view — they cannot edit reservations, guests, staff or settings.
        </p>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name or email…" class="input w-full pl-9">
            </div>
            <select name="role" class="input w-auto">
                <option value="">All roles</option>
                @foreach ($roles as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['role'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="active" class="input w-auto">
                <option value="">Any status</option>
                <option value="1" @selected(($filters['active'] ?? '') === '1')>Active</option>
                <option value="0" @selected(($filters['active'] ?? '') === '0')>Inactive</option>
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($users->isEmpty())
            <div class="p-6"><x-admin.empty icon="users" title="No users found" text="Adjust your filters or add a new user.">
                <x-slot:actions><a href="{{ route('admin.users.create') }}" class="btn btn-green">New user</a></x-slot:actions>
            </x-admin.empty></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">User</th>
                            <th class="px-5 py-3 font-bold">Role</th>
                            <th class="px-5 py-3 font-bold">Position</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 font-bold">Last login</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($users as $user)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $user->name }}{{ $user->id === auth()->id() ? ' (you)' : '' }}</p>
                                    <p class="text-xs text-ink/45">{{ $user->email }}</p>
                                </td>
                                <td class="px-5 py-3"><x-admin.badge tone="purple">{{ $user->roleLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-ink/70">{{ $user->position ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($user->active)
                                        <x-admin.badge tone="green">Active</x-admin.badge>
                                    @else
                                        <x-admin.badge tone="slate">Inactive</x-admin.badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-xs text-ink/55">{{ $user->last_login_at ? $user->last_login_at->format('j M Y H:i') : '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.users.edit', $user) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Remove this user?')">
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
            <div class="border-t border-black/5 px-5 py-3">{{ $users->links() }}</div>
        @endif
    </x-admin.card>
@endsection
