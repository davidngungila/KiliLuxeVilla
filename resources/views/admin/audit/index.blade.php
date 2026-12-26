@extends('admin.layouts.app')

@section('title', 'Audit log')
@section('heading', 'Audit log')
@section('subheading', 'A full trail of important actions taken in the system')

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search description…" class="input w-full pl-9">
            </div>
            <select name="action" class="input w-auto">
                <option value="">All actions</option>
                @foreach ($actions as $action)
                    <option value="{{ $action }}" @selected(($filters['action'] ?? '') === $action)>{{ $action }}</option>
                @endforeach
            </select>
            <select name="module" class="input w-auto">
                <option value="">All modules</option>
                @foreach ($modules as $module)
                    <option value="{{ $module }}" @selected(($filters['module'] ?? '') === $module)>{{ $module }}</option>
                @endforeach
            </select>
            <select name="user_id" class="input w-auto">
                <option value="">All users</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" @selected((string) ($filters['user_id'] ?? '') === (string) $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.audit.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($logs->isEmpty())
            <div class="p-6"><x-admin.empty icon="clipboard" title="No audit entries" text="Actions will be recorded here as the team works." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">When</th>
                            <th class="px-5 py-3 font-bold">User</th>
                            <th class="px-5 py-3 font-bold">Action</th>
                            <th class="px-5 py-3 font-bold">Module</th>
                            <th class="px-5 py-3 font-bold">Description</th>
                            <th class="px-5 py-3 font-bold">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($logs as $log)
                            <tr class="transition hover:bg-sand/60">
                                <td class="whitespace-nowrap px-5 py-3 text-ink/70">{{ $log->created_at->format('j M Y H:i') }}</td>
                                <td class="px-5 py-3 text-ink/70">{{ $log->user?->name ?? 'System' }}</td>
                                <td class="px-5 py-3"><span class="chip font-mono">{{ $log->action }}</span></td>
                                <td class="px-5 py-3">
                                    @if ($log->module)
                                        <x-admin.badge tone="blue">{{ $log->module }}</x-admin.badge>
                                    @else
                                        <span class="text-ink/35">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-ink/70">{{ $log->description ?: '—' }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/45">{{ $log->ip ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $logs->links() }}</div>
        @endif
    </x-admin.card>
@endsection
