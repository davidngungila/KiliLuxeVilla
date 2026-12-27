@extends('admin.layouts.app')

@section('title', 'Role access')
@section('heading', 'Role access')
@section('subheading', 'Module permissions by role')

@section('actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-soft"><x-admin.icon name="users" class="h-4 w-4" /> Users</a>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New user</a>
@endsection

@section('content')
    @php
        // Ordered MIS modules as they appear across the system.
        $moduleRows = [
            'dashboard' => 'Dashboard',
            'reservations' => 'Reservations',
            'calendar' => 'Calendar',
            'guests' => 'Guests',
            'stays' => 'Check-in & out',
            'feedback' => 'Feedback',
            'rates' => 'Rates & pricing',
            'invoices' => 'Invoices',
            'payments' => 'Payments',
            'housekeeping' => 'Housekeeping',
            'maintenance' => 'Maintenance',
            'inventory' => 'Inventory',
            'expenses' => 'Expenses',
            'staff' => 'Staff & roles',
            'reports' => 'Reports',
            'templates' => 'Messages',
            'seo' => 'SEO',
            'keywords' => 'Keywords',
            'users' => 'Users',
            'audit' => 'Audit log',
            'settings' => 'Settings',
        ];
        // Normalise legacy alias so the "Messages" module resolves correctly.
        $perms = collect($roleModules)
            ->map(fn ($mods) => collect($mods)->map(fn ($m) => $m === 'messages' ? 'templates' : $m)->all())
            ->all();
    @endphp

    <x-admin.card title="Module permissions by role" subtitle="Every account carries a role that gates its MIS modules." :padding="'p-0'">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                    <tr>
                        <th class="px-5 py-3 font-bold">Module</th>
                        @foreach ($roles as $key => $label)
                            <th class="px-5 py-3 text-center font-bold">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @foreach ($moduleRows as $module => $label)
                        <tr class="transition hover:bg-sand/60">
                            <td class="px-5 py-3 font-bold text-ink">{{ $label }}</td>
                            @foreach ($roles as $key => $roleLabel)
                                @php
                                    $allowed = in_array('*', $perms[$key] ?? [], true) || in_array($module, $perms[$key] ?? [], true);
                                @endphp
                                <td class="px-5 py-3 text-center">
                                    @if ($allowed)
                                        <span class="font-bold text-brand" title="Allowed">✓</span>
                                    @else
                                        <span class="text-ink/25" title="No access">—</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="border-t border-black/5 px-5 py-3">
            <p class="flex items-start gap-2 text-xs text-ink/50">
                <x-admin.icon name="warning" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-amber-500" />
                Accountants are restricted to the finance modules (invoices, payments, expenses, reports) as a read-only view — they cannot edit reservations, guests, staff or settings. Owner / Admin has full access to every module.
            </p>
        </div>
    </x-admin.card>
@endsection
