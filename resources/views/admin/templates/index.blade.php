@extends('admin.layouts.app')

@section('title', 'Messages')
@section('heading', 'Messages & templates')
@section('subheading', 'Templated guest communication across email, SMS & WhatsApp')

@section('content')
    {{-- Send a message --}}
    <x-admin.card title="Send a message" subtitle="Render a template and dispatch it to a reservation">
        <x-slot:actions>
            <a href="{{ route('admin.templates.log') }}" class="btn btn-ink-outline px-4 py-2 text-xs"><x-admin.icon name="list" class="h-4 w-4" /> Message log</a>
        </x-slot:actions>

        @if (session('wa_link'))
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                <p class="text-sm font-semibold text-emerald-800">WhatsApp link ready — open it to send the message from your device.</p>
                <a href="{{ session('wa_link') }}" target="_blank" rel="noopener" class="btn btn-whatsapp px-4 py-2 text-xs"><x-admin.icon name="chat" class="h-4 w-4" /> Open in WhatsApp</a>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.templates.send') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @csrf
            <x-admin.field label="Reservation" name="reservation_id">
                <select name="reservation_id" class="input w-full">
                    <option value="">— none (generic) —</option>
                    @foreach ($reservations as $res)
                        <option value="{{ $res->id }}" @selected(old('reservation_id') == $res->id)>{{ $res->reference }} · {{ $res->guest_name }}</option>
                    @endforeach
                </select>
            </x-admin.field>
            <x-admin.field label="Template" name="template_key" required>
                <select name="template_key" class="input w-full">
                    @foreach ($templateKeys as $tpl)
                        <option value="{{ $tpl['key'] }}" @selected(old('template_key') === $tpl['key'])>{{ $tpl['name'] }}</option>
                    @endforeach
                </select>
            </x-admin.field>
            <x-admin.field label="Channel" name="channel" hint="Leave blank to use the template channel.">
                <select name="channel" class="input w-full">
                    <option value="">— template default —</option>
                    @foreach ($channels as $val => $lab)
                        <option value="{{ $val }}" @selected(old('channel') === $val)>{{ $lab }}</option>
                    @endforeach
                </select>
            </x-admin.field>
            <x-admin.field label="Language" name="locale">
                <select name="locale" class="input w-full">
                    <option value="">— any —</option>
                    @foreach ($locales as $val => $lab)
                        <option value="{{ $val }}" @selected(old('locale') === $val)>{{ $lab }}</option>
                    @endforeach
                </select>
            </x-admin.field>
            <div class="sm:col-span-2 lg:col-span-4">
                <button type="submit" class="btn btn-green"><x-admin.icon name="chat" class="h-4 w-4" /> Send message</button>
            </div>
        </form>
    </x-admin.card>

    {{-- Templates grouped by key --}}
    <div class="mt-6 space-y-6">
        @forelse ($grouped as $key => $variants)
            <x-admin.card :padding="'p-0'" :title="$variants->first()->name" :subtitle="'Key: '.$key">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                            <tr>
                                <th class="px-5 py-3 font-bold">Name</th>
                                <th class="px-5 py-3 font-bold">Key</th>
                                <th class="px-5 py-3 font-bold">Channel</th>
                                <th class="px-5 py-3 font-bold">Locale</th>
                                <th class="px-5 py-3 font-bold">Active</th>
                                <th class="px-5 py-3 text-right font-bold">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @foreach ($variants as $template)
                                <tr class="transition hover:bg-sand/60">
                                    <td class="px-5 py-3 font-bold text-ink">{{ $template->name }}</td>
                                    <td class="px-5 py-3"><span class="chip font-mono">{{ $template->key }}</span></td>
                                    <td class="px-5 py-3"><x-admin.badge tone="blue">{{ $template->channelLabel() }}</x-admin.badge></td>
                                    <td class="px-5 py-3 text-ink/70">{{ $template->localeLabel() }}</td>
                                    <td class="px-5 py-3">
                                        @if ($template->active)
                                            <x-admin.badge tone="green">Active</x-admin.badge>
                                        @else
                                            <x-admin.badge tone="slate">Inactive</x-admin.badge>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end">
                                            <a href="{{ route('admin.templates.edit', $template) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-admin.card>
        @empty
            <x-admin.card><x-admin.empty icon="chat" title="No templates yet" text="Seed the message templates to get started." /></x-admin.card>
        @endforelse
    </div>
@endsection
