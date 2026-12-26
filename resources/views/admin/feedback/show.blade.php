@extends('admin.layouts.app')

@section('title', 'Feedback · '.($feedback->guest_name ?: 'Guest'))
@section('heading', 'Guest feedback')
@section('subheading', ($feedback->guest_name ?: (optional($feedback->guest)->name ?: 'Anonymous')).(optional($feedback->submitted_at) ? ' · '.$feedback->submitted_at->format('j M Y') : ''))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Ratings">
                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach (['rating' => 'Overall', 'cleanliness_rating' => 'Cleanliness', 'service_rating' => 'Service'] as $field => $label)
                        <div class="rounded-2xl border border-black/5 bg-sand/60 p-4 text-center">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">{{ $label }}</p>
                            <p class="mt-2 font-display text-3xl font-bold text-ink">{{ $feedback->{$field} ?? '—' }}</p>
                            <span class="mt-1 inline-flex items-center gap-1 font-bold text-amber-500">
                                @for ($i = 0; $i < (int) ($feedback->{$field} ?? 0); $i++)
                                    <x-admin.icon name="star" class="h-3.5 w-3.5" />
                                @endfor
                            </span>
                        </div>
                    @endforeach
                </div>
            </x-admin.card>

            <x-admin.card title="Comments">
                @if ($feedback->comments)
                    <p class="text-sm leading-relaxed text-ink/70">{{ $feedback->comments }}</p>
                @else
                    <x-admin.empty icon="chat" title="No comment provided" />
                @endif
            </x-admin.card>

            <x-admin.card title="Linked booking">
                @if ($feedback->reservation)
                    <a href="{{ route('admin.reservations.show', $feedback->reservation) }}" class="flex items-center justify-between gap-3">
                        <span>
                            <span class="block font-mono text-xs font-bold text-brand">{{ $feedback->reservation->reference }}</span>
                            <span class="block text-xs text-ink/45">{{ $feedback->reservation->check_in->format('j M') }} → {{ $feedback->reservation->check_out->format('j M Y') }} · {{ $feedback->reservation->guest_name }}</span>
                        </span>
                        <x-admin.badge :tone="$feedback->reservation->statusTone()">{{ $feedback->reservation->statusLabel() }}</x-admin.badge>
                    </a>
                @else
                    <p class="text-sm text-ink/45">Not linked to a reservation.</p>
                @endif

                @if ($feedback->guest)
                    <a href="{{ route('admin.guests.show', $feedback->guest) }}" class="mt-4 flex items-center gap-3 border-t border-black/5 pt-4">
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-brand/10 font-display font-bold text-brand">{{ strtoupper(substr($feedback->guest->name, 0, 1)) }}</span>
                        <span>
                            <span class="block font-bold text-ink">{{ $feedback->guest->name }}</span>
                            <span class="block text-xs text-ink/50">{{ $feedback->guest->total_stays }} stay(s){{ $feedback->guest->isRepeat() ? ' · repeat guest' : '' }}</span>
                        </span>
                    </a>
                @endif
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Moderation">
                <form method="POST" action="{{ route('admin.feedback.update', $feedback) }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <x-admin.field label="Status" name="status" required>
                        <select name="status" class="input w-full">
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected($feedback->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <div class="space-y-3">
                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="published" value="1" class="h-4 w-4 rounded border-black/20" @checked($feedback->published)>
                            Published on the website
                        </label>
                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="needs_follow_up" value="1" class="h-4 w-4 rounded border-black/20" @checked($feedback->needs_follow_up)>
                            Needs follow-up
                        </label>
                    </div>
                    <button class="btn btn-green w-full"><x-admin.icon name="check" class="h-4 w-4" /> Save moderation</button>
                </form>

                <form method="POST" action="{{ route('admin.feedback.follow-up', $feedback) }}" class="mt-4 border-t border-black/5 pt-4">
                    @csrf
                    <button class="btn btn-outline w-full"><x-admin.icon name="wrench" class="h-4 w-4" /> Create follow-up task</button>
                </form>
            </x-admin.card>

            <x-admin.card>
                <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline w-full"><x-admin.icon name="arrow-left" class="h-4 w-4" /> All feedback</a>
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.feedback.destroy', $feedback) }}" onsubmit="return confirm('Delete this feedback permanently?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete feedback</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
