@extends('admin.layouts.app')

@section('title', 'Feedback')
@section('heading', 'Guest feedback')
@section('subheading', 'Reviews, ratings & moderation')

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="rating" class="input w-auto">
                <option value="">All ratings</option>
                @foreach ([5, 4, 3, 2, 1] as $star)
                    <option value="{{ $star }}" @selected((string) ($filters['rating'] ?? '') === (string) $star)>{{ $star }} star{{ $star > 1 ? 's' : '' }}</option>
                @endforeach
            </select>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="needs_follow_up" class="input w-auto">
                <option value="">Any follow-up</option>
                <option value="1" @selected((string) ($filters['needs_follow_up'] ?? '') === '1')>Needs follow-up</option>
                <option value="0" @selected((string) ($filters['needs_follow_up'] ?? '') === '0')>No follow-up needed</option>
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.feedback.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($feedback->isEmpty())
            <div class="p-6"><x-admin.empty icon="star" title="No feedback found" text="Guest reviews will appear here as they are submitted." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Guest</th>
                            <th class="px-5 py-3 font-bold">Rating</th>
                            <th class="px-5 py-3 font-bold">Comment</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 font-bold">Submitted</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($feedback as $item)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $item->guest_name ?: (optional($item->guest)->name ?: 'Anonymous') }}</p>
                                    @if ($item->reservation)
                                        <a href="{{ route('admin.reservations.show', $item->reservation) }}" class="font-mono text-xs text-brand hover:underline">{{ $item->reservation->reference }}</a>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1 font-bold text-amber-500">
                                        {{ $item->rating ?? '—' }}<x-admin.icon name="star" class="h-3.5 w-3.5" />
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-ink/70">
                                    {{ \Illuminate\Support\Str::limit($item->comments, 90) ?: '—' }}
                                    @if ($item->needs_follow_up)
                                        <span class="mt-1 block"><x-admin.badge tone="red">Needs follow-up</x-admin.badge></span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <x-admin.badge :tone="['new' => 'amber', 'reviewed' => 'blue', 'published' => 'green'][$item->status] ?? 'ink'">{{ $item->statusLabel() }}</x-admin.badge>
                                </td>
                                <td class="px-5 py-3 text-xs text-ink/45">{{ optional($item->submitted_at)->format('j M Y') ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.feedback.show', $item) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.feedback.edit', $item) }}" class="icon-action" title="Moderate"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $feedback->links() }}</div>
        @endif
    </x-admin.card>
@endsection
