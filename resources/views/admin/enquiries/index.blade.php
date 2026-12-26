@extends('admin.layouts.app')

@section('title', 'Enquiries')
@section('heading', 'Enquiries')
@section('subheading', 'Website bookings, contact messages & newsletter signups')

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, email, phone…" class="input w-full pl-9">
            </div>
            <select name="type" class="input w-auto">
                <option value="">All types</option>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.enquiries.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($enquiries->isEmpty())
            <div class="p-6"><x-admin.empty icon="chat" title="No enquiries found" text="New website enquiries will appear here." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">From</th>
                            <th class="px-5 py-3 font-bold">Type</th>
                            <th class="px-5 py-3 font-bold">Message</th>
                            <th class="px-5 py-3 font-bold">Received</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($enquiries as $enquiry)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $enquiry->name ?: '—' }}</p>
                                    <p class="text-xs text-ink/45">{{ $enquiry->email ?: $enquiry->phone ?: '—' }}</p>
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ ucfirst((string) $enquiry->type) }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ \Illuminate\Support\Str::limit($enquiry->message, 80) ?: '—' }}</td>
                                <td class="px-5 py-3 text-xs text-ink/45">{{ $enquiry->created_at->format('j M Y') }}</td>
                                <td class="px-5 py-3"><x-admin.badge :tone="['new' => 'amber', 'read' => 'blue', 'replied' => 'green', 'converted' => 'purple', 'archived' => 'slate'][$enquiry->status] ?? 'ink'">{{ ucfirst((string) $enquiry->status) }}</x-admin.badge></td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.enquiries.show', $enquiry) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $enquiries->links() }}</div>
        @endif
    </x-admin.card>
@endsection
