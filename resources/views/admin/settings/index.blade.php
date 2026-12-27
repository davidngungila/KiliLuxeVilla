@extends('admin.layouts.app')

@section('title', 'System settings')
@section('heading', 'System settings')
@section('subheading', 'Villa, stays, policies, notifications, email & SMS, finance & invoicing')

@php
    $tabs = [
        'general' => ['label' => 'General', 'icon' => 'cog'],
        'stays' => ['label' => 'Stays', 'icon' => 'bed'],
        'policies' => ['label' => 'Policies', 'icon' => 'file'],
        'notifications' => ['label' => 'Notifications', 'icon' => 'bell'],
        'communication' => ['label' => 'Communication', 'icon' => 'mail'],
        'finance' => ['label' => 'Finance', 'icon' => 'coins'],
        'invoice' => ['label' => 'Invoice', 'icon' => 'receipt'],
    ];
@endphp

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" x-data="{ tab: 'general' }">
        @csrf
        @method('PUT')

        <x-admin.card :padding="'p-0'">
            <div class="flex flex-wrap items-center gap-2 border-b border-black/5 px-5 py-4">
                @foreach ($tabs as $tabKey => $tabMeta)
                    <button type="button" @click="tab = '{{ $tabKey }}'"
                            class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-xs font-bold transition"
                            :class="tab === '{{ $tabKey }}' ? 'bg-brand text-white' : 'border border-black/10 bg-white text-ink/70 hover:border-brand/40'">
                        <x-admin.icon :name="$tabMeta['icon']" class="h-4 w-4" />
                        {{ $tabMeta['label'] }}
                    </button>
                @endforeach
                <button type="submit" class="btn btn-green ml-auto px-4 py-2 text-xs"><x-admin.icon name="check" class="h-4 w-4" /> Save settings</button>
            </div>

            <div class="p-6">
                @foreach ($schema as $group => $fields)
                    <div x-show="tab === '{{ $group }}'" x-cloak>
                        <div class="grid gap-5 sm:grid-cols-2">
                            @foreach ($fields as $key => $meta)
                                @php
                                    $isSecret = ($meta['type'] ?? 'string') === 'secret';
                                    $value = $isSecret ? '' : old($key, setting($key, $meta['default'] ?? ''));
                                @endphp

                                @switch($meta['type'])
                                    @case('bool')
                                        <div class="sm:col-span-2">
                                            <label class="flex items-center gap-3 rounded-xl border border-black/5 bg-sand/40 px-4 py-3 text-sm font-bold text-ink">
                                                <input type="checkbox" name="{{ $key }}" value="1" class="h-4 w-4 rounded border-black/20" @checked((string) $value === '1')>
                                                {{ $meta['label'] }}
                                            </label>
                                            @if (! empty($meta['hint']))
                                                <p class="mt-1 text-xs text-ink/45">{{ $meta['hint'] }}</p>
                                            @endif
                                        </div>
                                        @break

                                    @case('text')
                                        <div class="sm:col-span-2">
                                            <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                                <textarea name="{{ $key }}" rows="4" class="input w-full">{{ $value }}</textarea>
                                            </x-admin.field>
                                        </div>
                                        @break

                                    @case('select')
                                        <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                            <select name="{{ $key }}" class="input w-full">
                                                @foreach ($meta['options'] as $optVal => $optLab)
                                                    <option value="{{ $optVal }}" @selected((string) $value === (string) $optVal)>{{ $optLab }}</option>
                                                @endforeach
                                            </select>
                                        </x-admin.field>
                                        @break

                                    @case('time')
                                        <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                            <input type="time" name="{{ $key }}" value="{{ $value }}" class="input w-full">
                                        </x-admin.field>
                                        @break

                                    @case('int')
                                        <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                            <input type="number" name="{{ $key }}" value="{{ $value }}" class="input w-full">
                                        </x-admin.field>
                                        @break

                                    @case('secret')
                                        <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                            <input type="password" name="{{ $key }}" value="" autocomplete="new-password"
                                                   placeholder="{{ setting($key) ? '•••••••• (leave blank to keep)' : 'Not set' }}"
                                                   class="input w-full font-mono">
                                        </x-admin.field>
                                        @break

                                    @default
                                        <x-admin.field :label="$meta['label']" :name="$key" :hint="$meta['hint'] ?? null">
                                            <input type="text" name="{{ $key }}" value="{{ $value }}" class="input w-full">
                                        </x-admin.field>
                                @endswitch
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="mt-6 flex items-center gap-3 border-t border-black/5 pt-5">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save settings</button>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-ink-outline">Reset</a>
                </div>
            </div>
        </x-admin.card>
    </form>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <x-admin.card title="Reference" subtitle="Read-only defaults from config">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Brand</dt><dd class="text-right font-bold">{{ $site['brand']['name'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Tagline</dt><dd class="text-right text-ink/70">{{ $site['brand']['tagline'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Phone</dt><dd class="text-right font-bold">{{ $site['contact']['phone'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Email</dt><dd class="text-right font-bold">{{ $site['contact']['email'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Address</dt><dd class="text-right text-ink/70">{{ $site['contact']['address'] }}, {{ $site['contact']['city'] }}</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-ink/55">Country</dt><dd class="text-right text-ink/70">{{ $site['contact']['country'] }}</dd></div>
            </dl>
            <p class="mt-3 text-xs text-ink/45">Saved settings override these config values wherever the system reads them.</p>
        </x-admin.card>

        <x-admin.card title="Staff roles" subtitle="Available role assignments">
            <div class="flex flex-wrap gap-2">
                @foreach ($roles as $key => $label)
                    <span class="chip">{{ $label }}</span>
                @endforeach
            </div>
            <p class="mt-3 text-xs text-ink/45">Roles are defined in <span class="font-mono">config/mis.php</span> and gate each module's access. Manage accounts under Users.</p>
        </x-admin.card>
    </div>
@endsection
