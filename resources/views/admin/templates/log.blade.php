@extends('admin.layouts.app')

@section('title', 'Message log')
@section('heading', 'Message log')
@section('subheading', 'Every outbound notification recorded by the system')

@section('actions')
    <a href="{{ route('admin.templates.index') }}" class="btn btn-soft"><x-admin.icon name="chat" class="h-4 w-4" /> Templates</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="channel" class="input w-auto">
                <option value="">All channels</option>
                @foreach ($channels as $val => $lab)
                    <option value="{{ $val }}" @selected(($filters['channel'] ?? '') === $val)>{{ $lab }}</option>
                @endforeach
            </select>
            <select name="status" class="input w-auto">
                <option value="">All statuses</option>
                @foreach ($statuses as $val => $lab)
                    <option value="{{ $val }}" @selected(($filters['status'] ?? '') === $val)>{{ $lab }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.templates.log') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($notifications->isEmpty())
            <div class="p-6"><x-admin.empty icon="mail" title="No messages yet" text="Sent messages will appear here." /></div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">When</th>
                            <th class="px-5 py-3 font-bold">Template</th>
                            <th class="px-5 py-3 font-bold">Channel</th>
                            <th class="px-5 py-3 font-bold">Recipient</th>
                            <th class="px-5 py-3 font-bold">Reservation</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($notifications as $note)
                            @php $tone = ['sent' => 'green', 'failed' => 'red', 'queued' => 'amber'][$note->status] ?? 'slate'; @endphp
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3 text-ink/70">{{ $note->created_at->format('j M Y H:i') }}</td>
                                <td class="px-5 py-3"><span class="chip font-mono">{{ $note->template_key ?: '—' }}</span></td>
                                <td class="px-5 py-3"><x-admin.badge tone="blue">{{ ucfirst($note->channel) }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-ink/70">{{ $note->recipient ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($note->reservation)
                                        <a href="{{ route('admin.reservations.show', $note->reservation) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $note->reservation->reference }}</a>
                                    @else
                                        <span class="text-ink/35">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <x-admin.badge :tone="$tone">{{ ucfirst($note->status) }}</x-admin.badge>
                                    @if ($note->error)
                                        <p class="mt-1 text-xs text-red-600">{{ $note->error }}</p>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-black/5 px-5 py-3">{{ $notifications->links() }}</div>
        @endif
    </x-admin.card>
@endsection
