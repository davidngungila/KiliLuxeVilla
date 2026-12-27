@extends('admin.layouts.app')

@section('title', 'Guest · '.$guest->name)
@section('heading', $guest->name)
@section('subheading', 'Guest profile' . ($guest->isRepeat() ? ' · repeat guest' : ''))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Profile">
                <div class="flex items-center gap-4">
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-brand/10 font-display text-xl font-bold text-brand">{{ strtoupper(substr($guest->name, 0, 1)) }}</span>
                    <div class="min-w-0">
                        <p class="font-display text-lg font-bold text-ink">{{ $guest->name }}</p>
                        <div class="mt-1 flex flex-wrap gap-1">
                            @if ($guest->isRepeat())
                                <x-admin.badge tone="brand">Repeat guest</x-admin.badge>
                            @endif
                            <x-admin.badge tone="ink">{{ $guest->total_stays }} stay(s)</x-admin.badge>
                            @if ($guest->marketing_consent)
                                <x-admin.badge tone="green">Marketing consent</x-admin.badge>
                            @endif
                            @if ($guest->blacklisted)
                                <x-admin.badge tone="red">Blacklisted</x-admin.badge>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-outline ml-auto" data-no-modal><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Email</p>
                        <p class="mt-1 font-bold text-ink">{{ $guest->email ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Phone</p>
                        <p class="mt-1 font-bold text-ink">{{ $guest->phone ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Location</p>
                        <p class="mt-1 text-ink/70">{{ $guest->city ?: '—' }}{{ $guest->country ? ', '.$guest->country : '' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Date of birth</p>
                        <p class="mt-1 text-ink/70">{{ optional($guest->date_of_birth)->format('j M Y') ?: '—' }}</p>
                    </div>
                </div>

                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    @if ($guest->address)
                        <div class="rounded-xl bg-sand p-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Address</p>
                            <p class="mt-1 text-sm text-ink/70">{{ $guest->address }}</p>
                        </div>
                    @endif
                    @if ($guest->preferences)
                        <div class="rounded-xl bg-sand p-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Preferences</p>
                            <p class="mt-1 text-sm text-ink/70">{{ $guest->preferences }}</p>
                        </div>
                    @endif
                </div>

                @if ($guest->notes)
                    <div class="mt-4 rounded-xl bg-amber-50 p-3">
                        <p class="text-xs font-bold uppercase tracking-wide text-amber-700/70">Internal notes</p>
                        <p class="mt-1 text-sm text-amber-900/80">{{ $guest->notes }}</p>
                    </div>
                @endif
            </x-admin.card>

            {{-- Stay history --}}
            <x-admin.card title="Stay history" :subtitle="$guest->reservations->count() . ' reservation(s)'" :padding="'p-0'">
                @if ($guest->reservations->isEmpty())
                    <div class="p-6"><x-admin.empty icon="calendar" title="No stays yet" text="Reservations for this guest will appear here." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Reference</th>
                                    <th class="px-5 py-3 font-bold">Stay</th>
                                    <th class="px-5 py-3 font-bold">Status</th>
                                    <th class="px-5 py-3 text-right font-bold">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($guest->reservations as $res)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3">
                                            <a href="{{ route('admin.reservations.show', $res) }}" class="font-mono text-xs font-bold text-brand hover:underline">{{ $res->reference }}</a>
                                        </td>
                                        <td class="px-5 py-3 text-ink/70">
                                            {{ $res->check_in->format('j M') }} → {{ $res->check_out->format('j M Y') }}
                                            <span class="block text-xs text-ink/45">{{ $res->nights }} nights · {{ $res->adults + $res->children }} guests</span>
                                        </td>
                                        <td class="px-5 py-3"><x-admin.badge :tone="$res->statusTone()">{{ $res->statusLabel() }}</x-admin.badge></td>
                                        <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($res->total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>

            {{-- Feedback --}}
            <x-admin.card title="Feedback" :subtitle="$guest->feedback->count() . ' submission(s)'">
                @forelse ($guest->feedback as $item)
                    <a href="{{ route('admin.feedback.show', $item) }}" class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                        <div class="min-w-0">
                            <p class="flex items-center gap-1 font-bold text-ink">
                                {{ $item->rating ?? '—' }}<x-admin.icon name="star" class="h-3.5 w-3.5 text-amber-500" />
                            </p>
                            <p class="truncate text-xs text-ink/50">{{ \Illuminate\Support\Str::limit($item->comments, 80) ?: 'No comment' }}</p>
                        </div>
                        <x-admin.badge :tone="['new' => 'amber', 'reviewed' => 'blue', 'published' => 'green'][$item->status] ?? 'ink'">{{ $item->statusLabel() }}</x-admin.badge>
                    </a>
                @empty
                    <x-admin.empty icon="star" title="No feedback yet" />
                @endforelse
            </x-admin.card>
        </div>

        {{-- Right column --}}
        <div class="space-y-6">
            <x-admin.card title="Identification">
                @if ($guest->id_number)
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between"><dt class="text-ink/55">Type</dt><dd class="font-bold">{{ ucfirst(str_replace('_', ' ', (string) $guest->id_type)) }}</dd></div>
                        <div class="flex justify-between"><dt class="text-ink/55">Number</dt><dd class="font-mono font-bold">{{ $guest->id_number }}</dd></div>
                    </dl>
                @else
                    <p class="text-sm text-ink/45">No identification number on file.</p>
                @endif

                <div class="mt-4 space-y-2">
                    @forelse ($guest->documents as $document)
                        <div class="flex items-center justify-between gap-3 rounded-xl bg-sand px-3 py-2">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-ink">{{ $document->typeLabel() }}{{ $document->number ? ' · '.$document->number : '' }}</p>
                                <p class="text-xs text-ink/45">{{ $document->expires_at ? 'Expires '.$document->expires_at->format('j M Y') : 'No expiry' }}</p>
                            </div>
                            <div class="flex items-center gap-1">
                                @if ($document->file_path)
                                    <a href="{{ asset('storage/'.$document->file_path) }}" target="_blank" rel="noopener" class="icon-action" title="View file"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                @endif
                                <form method="POST" action="{{ route('admin.guests.documents.destroy', [$guest, $document]) }}" onsubmit="return confirm('Remove this document?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-ink/45">No documents uploaded.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('admin.guests.documents.store', $guest) }}" enctype="multipart/form-data" class="mt-4 space-y-3 border-t border-black/5 pt-4">
                    @csrf
                    <div class="grid gap-3 sm:grid-cols-2">
                        <x-admin.field label="Type" name="type" required>
                            <select name="type" class="input w-full">
                                @foreach (['passport' => 'Passport', 'national_id' => 'National ID', 'visa' => 'Visa', 'other' => 'Other'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('type') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-admin.field>
                        <x-admin.field label="Number" name="number">
                            <input type="text" name="number" value="{{ old('number') }}" class="input w-full">
                        </x-admin.field>
                    </div>
                    <x-admin.field label="Expires at" name="expires_at">
                        <input type="date" name="expires_at" value="{{ old('expires_at') }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="File" name="file" hint="PDF or image, up to 5 MB.">
                        <input type="file" name="file" class="input w-full">
                    </x-admin.field>
                    <button type="submit" class="btn btn-green w-full"><x-admin.icon name="download" class="h-4 w-4" /> Upload document</button>
                </form>
            </x-admin.card>

            <x-admin.card title="Flags">
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-ink/55">Marketing consent</span>
                        <x-admin.badge :tone="$guest->marketing_consent ? 'green' : 'ink'">{{ $guest->marketing_consent ? 'Given' : 'Not given' }}</x-admin.badge>
                    </li>
                    <li class="flex items-center justify-between gap-3">
                        <span class="text-ink/55">Blacklisted</span>
                        <x-admin.badge :tone="$guest->blacklisted ? 'red' : 'ink'">{{ $guest->blacklisted ? 'Yes' : 'No' }}</x-admin.badge>
                    </li>
                </ul>

                @if ($guest->blacklisted)
                    <p class="mt-4 rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700">⚠ Blacklisted{{ $guest->caution_note ? ' — '.$guest->caution_note : '' }}</p>
                @endif
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.guests.destroy', $guest) }}" onsubmit="return confirm('Delete this guest permanently?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete guest</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
