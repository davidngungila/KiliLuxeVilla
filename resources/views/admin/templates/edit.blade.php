@extends('admin.layouts.app')

@section('title', 'Edit template · '.$template->name)
@section('heading', $template->name)
@section('subheading', 'Key: '.$template->key.' · '.$template->channelLabel().' · '.$template->localeLabel())

@section('back')
    <a href="{{ route('admin.templates.index') }}" class="btn btn-green btn-sm">← All messages</a>
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('admin.templates.update', $template) }}">
                @csrf
                @method('PUT')
                <x-admin.card title="Template content">
                    <div class="space-y-4">
                        <x-admin.field label="Name" name="name" required>
                            <input type="text" name="name" value="{{ old('name', $template->name) }}" class="input w-full" required>
                        </x-admin.field>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <x-admin.field label="Channel" name="channel" required>
                                <select name="channel" class="input w-full">
                                    @foreach (['email' => 'Email', 'sms' => 'SMS', 'whatsapp' => 'WhatsApp'] as $val => $lab)
                                        <option value="{{ $val }}" @selected(old('channel', $template->channel) === $val)>{{ $lab }}</option>
                                    @endforeach
                                </select>
                            </x-admin.field>
                            <x-admin.field label="Language" name="locale" required>
                                <select name="locale" class="input w-full">
                                    @foreach (['en' => 'English', 'sw' => 'Kiswahili'] as $val => $lab)
                                        <option value="{{ $val }}" @selected(old('locale', $template->locale) === $val)>{{ $lab }}</option>
                                    @endforeach
                                </select>
                            </x-admin.field>
                            <x-admin.field label="Key" hint="Fixed identifier used by the system.">
                                <input type="text" value="{{ $template->key }}" class="input w-full font-mono text-xs" disabled>
                            </x-admin.field>
                        </div>

                        <x-admin.field label="Subject" name="subject" hint="Used for email only. Leave blank for SMS & WhatsApp.">
                            <input type="text" name="subject" value="{{ old('subject', $template->subject) }}" class="input w-full">
                        </x-admin.field>

                        <x-admin.field label="Body" name="body" required>
                            <textarea name="body" rows="12" class="input w-full font-mono text-sm" required>{{ old('body', $template->body) }}</textarea>
                        </x-admin.field>

                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $template->active))>
                            Active
                        </label>
                    </div>

                    <div class="mt-5 flex items-center gap-3">
                        <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save template</button>
                        <a href="{{ route('admin.templates.index') }}" class="btn btn-ink-outline">Cancel</a>
                    </div>
                </x-admin.card>
            </form>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Merge tokens" subtitle="Insert these into the subject or body">
                <dl class="space-y-2 text-sm">
                    @foreach ($tokens as $token => $value)
                        <div class="flex items-start justify-between gap-3 border-b border-black/5 pb-2 last:border-0">
                            <dt><span class="chip font-mono">{{ '{{'.$token.'}}' }}</span></dt>
                            <dd class="max-w-[55%] break-words text-right text-xs text-ink/50">{{ $value !== '' ? $value : '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
                <p class="mt-3 text-xs text-ink/45">Reservation tokens (guest name, reference, dates, totals) fill in automatically when a message is sent for a specific booking.</p>
            </x-admin.card>
        </div>
    </div>
@endsection
