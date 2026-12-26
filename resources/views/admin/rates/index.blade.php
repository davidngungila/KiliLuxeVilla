@extends('admin.layouts.app')

@php
    $isEdit = (bool) $plan;
    $planAction = $isEdit ? route('admin.rates.plans.update', $plan) : route('admin.rates.plans.store');
    $currencies = ['USD', 'TZS', 'EUR', 'GBP', 'KES'];
    $formatRate = function ($field, $value) {
        if ($value === null || $value === '') {
            return '—';
        }
        return match ($field) {
            'base_nightly', 'weekend_nightly' => money((float) $value),
            'tax_percent' => rtrim(rtrim(number_format((float) $value, 2), '0'), '.').'%',
            default => $value,
        };
    };
@endphp

@section('title', 'Rates & pricing')
@section('heading', 'Rates & pricing')
@section('subheading', 'Nightly rates, seasons, promo codes & extra services')

@section('content')
    <div x-data="{ tab: 'plan' }">
        <div class="mb-5 flex flex-wrap items-center gap-2">
            @foreach (['plan' => 'Rate plan', 'seasons' => 'Seasons', 'promos' => 'Promos', 'services' => 'Services price list', 'history' => 'History'] as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'"
                        class="rounded-full px-3.5 py-1.5 text-xs font-bold transition"
                        :class="tab === '{{ $key }}' ? 'bg-brand text-white' : 'border border-black/10 bg-white text-ink/70 hover:border-brand/40'">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Rate plan --}}
        <div x-show="tab === 'plan'" x-cloak class="space-y-6">
            <x-admin.card :title="$isEdit ? 'Rate plan · '.$plan->name : 'Rate plan'" subtitle="Base and weekend pricing, fees and tax">
                <form method="POST" action="{{ $planAction }}">
                    @csrf
                    @if ($isEdit) @method('PUT') @endif

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.field label="Plan name" name="name" required>
                            <input type="text" name="name" value="{{ old('name', $plan->name ?? 'Standard rate') }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="Currency" name="currency" required>
                            <select name="currency" class="input w-full">
                                @foreach ($currencies as $code)
                                    <option value="{{ $code }}" @selected(old('currency', $plan->currency ?? 'USD') === $code)>{{ $code }}</option>
                                @endforeach
                            </select>
                        </x-admin.field>
                        <x-admin.field label="Base nightly" name="base_nightly" required>
                            <input type="number" step="0.01" min="0" name="base_nightly" value="{{ old('base_nightly', $plan->base_nightly ?? 0) }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="Weekend nightly" name="weekend_nightly" hint="Friday & Saturday nights.">
                            <input type="number" step="0.01" min="0" name="weekend_nightly" value="{{ old('weekend_nightly', $plan->weekend_nightly ?? 0) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Cleaning fee" name="cleaning_fee">
                            <input type="number" step="0.01" min="0" name="cleaning_fee" value="{{ old('cleaning_fee', $plan->cleaning_fee ?? 0) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Extra guest fee" name="extra_guest_fee">
                            <input type="number" step="0.01" min="0" name="extra_guest_fee" value="{{ old('extra_guest_fee', $plan->extra_guest_fee ?? 0) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Extra guest after" name="extra_guest_after" hint="Guests included before the fee applies.">
                            <input type="number" min="0" name="extra_guest_after" value="{{ old('extra_guest_after', $plan->extra_guest_after ?? 4) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Max guests" name="max_guests">
                            <input type="number" min="1" name="max_guests" value="{{ old('max_guests', $plan->max_guests ?? 8) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Tax percent" name="tax_percent">
                            <input type="number" step="0.01" min="0" max="100" name="tax_percent" value="{{ old('tax_percent', $plan->tax_percent ?? 0) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Long-stay discount percent" name="long_stay_discount_percent">
                            <input type="number" step="0.01" min="0" max="100" name="long_stay_discount_percent" value="{{ old('long_stay_discount_percent', $plan->long_stay_discount_percent ?? 0) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Long-stay minimum nights" name="long_stay_min_nights">
                            <input type="number" min="0" name="long_stay_min_nights" value="{{ old('long_stay_min_nights', $plan->long_stay_min_nights ?? 7) }}" class="input w-full">
                        </x-admin.field>
                    </div>

                    <div class="mt-4">
                        <x-admin.field label="Notes" name="notes">
                            <textarea name="notes" rows="2" class="input w-full">{{ old('notes', $plan->notes ?? '') }}</textarea>
                        </x-admin.field>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-6">
                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="is_default" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('is_default', $plan->is_default ?? false))>
                            Default plan
                        </label>
                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $plan ? $plan->active : true))>
                            Active
                        </label>
                    </div>

                    <div class="mt-5 flex items-center gap-2">
                        <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save plan' : 'Create plan' }}</button>
                    </div>
                </form>
            </x-admin.card>

            <x-admin.card title="All rate plans" :padding="'p-0'">
                @if ($plans->isEmpty())
                    <div class="p-6"><x-admin.empty icon="tag" title="No rate plans" text="Create your first rate plan above." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Plan</th>
                                    <th class="px-5 py-3 text-right font-bold">Base</th>
                                    <th class="px-5 py-3 text-right font-bold">Weekend</th>
                                    <th class="px-5 py-3 text-right font-bold">Tax</th>
                                    <th class="px-5 py-3 font-bold">Status</th>
                                    <th class="px-5 py-3 text-right font-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($plans as $item)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3 font-bold text-ink">{{ $item->name }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($item->base_nightly, $item->currency) }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($item->weekend_nightly, $item->currency) }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ rtrim(rtrim(number_format((float) $item->tax_percent, 2), '0'), '.') }}%</td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center gap-2">
                                                @if ($item->is_default)<x-admin.badge tone="brand">Default</x-admin.badge>@endif
                                                @if ($item->active)<x-admin.badge tone="green">Active</x-admin.badge>@else<x-admin.badge tone="slate">Inactive</x-admin.badge>@endif
                                            </div>
                                        </td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center justify-end gap-1">
                                                @if (! $item->is_default && (! $plan || $item->getKey() !== $plan->getKey()))
                                                    <form method="POST" action="{{ route('admin.rates.plans.destroy', $item) }}" onsubmit="return confirm('Delete this rate plan?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>

        {{-- Seasons --}}
        <div x-show="tab === 'seasons'" x-cloak class="space-y-6">
            <x-admin.card title="Seasonal rates" subtitle="Overrides the base rate for a date range" :padding="'p-0'">
                @if ($seasons->isEmpty())
                    <div class="p-6"><x-admin.empty icon="calendar" title="No seasons" text="Add a season below to override rates for peak dates." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Season</th>
                                    <th class="px-5 py-3 font-bold">Dates</th>
                                    <th class="px-5 py-3 text-right font-bold">Nightly</th>
                                    <th class="px-5 py-3 text-right font-bold">Min nights</th>
                                    <th class="px-5 py-3 text-right font-bold">Priority</th>
                                    <th class="px-5 py-3 font-bold">Status</th>
                                    <th class="px-5 py-3 text-right font-bold">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($seasons as $season)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3 font-bold text-ink">{{ $season->name }}</td>
                                        <td class="px-5 py-3 text-ink/70">{{ $season->start_date->format('j M Y') }} → {{ $season->end_date->format('j M Y') }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($season->nightly_rate, $plan->currency) }}</td>
                                        <td class="px-5 py-3 text-right text-ink/70">{{ $season->min_nights }}</td>
                                        <td class="px-5 py-3 text-right text-ink/70">{{ $season->priority }}</td>
                                        <td class="px-5 py-3">@if ($season->active)<x-admin.badge tone="green">Active</x-admin.badge>@else<x-admin.badge tone="slate">Inactive</x-admin.badge>@endif</td>
                                        <td class="px-5 py-3">
                                            <div class="flex items-center justify-end gap-1">
                                                <form method="POST" action="{{ route('admin.rates.seasons.destroy', $season) }}" onsubmit="return confirm('Delete this season?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>

            @if ($plan)
                <x-admin.card title="Add a season">
                    <form method="POST" action="{{ route('admin.rates.seasons.store') }}" class="grid gap-4 sm:grid-cols-3">
                        @csrf
                        <input type="hidden" name="rate_plan_id" value="{{ $plan->getKey() }}">
                        <x-admin.field label="Season name" name="name" required>
                            <input type="text" name="name" value="{{ old('name') }}" class="input w-full" required placeholder="Peak season">
                        </x-admin.field>
                        <x-admin.field label="Start date" name="start_date" required>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="End date" name="end_date" required>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="Nightly rate" name="nightly_rate" required>
                            <input type="number" step="0.01" min="0" name="nightly_rate" value="{{ old('nightly_rate') }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="Min nights" name="min_nights">
                            <input type="number" min="1" name="min_nights" value="{{ old('min_nights', 1) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Priority" name="priority" hint="Higher wins when seasons overlap.">
                            <input type="number" min="0" name="priority" value="{{ old('priority', 0) }}" class="input w-full">
                        </x-admin.field>
                        <div class="sm:col-span-3 flex flex-wrap items-center gap-6">
                            <label class="flex items-center gap-3 text-sm font-bold">
                                <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', true))>
                                Active
                            </label>
                            <button type="submit" class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Add season</button>
                        </div>
                    </form>
                </x-admin.card>
            @else
                <x-admin.card>
                    <p class="text-sm text-amber-700">Create a rate plan first, then add seasonal rates.</p>
                </x-admin.card>
            @endif
        </div>

        {{-- Promos --}}
        <div x-show="tab === 'promos'" x-cloak class="space-y-6">
            <x-admin.card title="Promo codes" subtitle="Discounts applied at booking">
                @if ($promos->isEmpty())
                    <x-admin.empty icon="percent" title="No promo codes" text="Add a promo code below." />
                @else
                    <div x-data="{ editing: null }" class="space-y-3">
                        @foreach ($promos as $promo)
                            <div class="rounded-xl border border-black/5 bg-white p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="font-mono text-sm font-bold text-ink">{{ $promo->code }}</p>
                                        <p class="text-xs text-ink/45">
                                            {{ $promo->type === 'percent' ? rtrim(rtrim(number_format((float) $promo->value, 2), '0'), '.').'% off' : money($promo->value).' off' }}
                                            · min {{ $promo->min_nights }} nights
                                            @if ($promo->valid_from || $promo->valid_to)
                                                · {{ $promo->valid_from?->format('j M Y') ?? '—' }} → {{ $promo->valid_to?->format('j M Y') ?? '—' }}
                                            @endif
                                            @if ($promo->usage_limit !== null) · {{ $promo->used_count }}/{{ $promo->usage_limit }} used @endif
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        @if ($promo->active)<x-admin.badge tone="green">Active</x-admin.badge>@else<x-admin.badge tone="slate">Inactive</x-admin.badge>@endif
                                        <button type="button" class="icon-action" title="Edit" @click="editing = editing === {{ $promo->id }} ? null : {{ $promo->id }}">
                                            <x-admin.icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <form method="POST" action="{{ route('admin.rates.promos.destroy', $promo) }}" onsubmit="return confirm('Delete this promo code?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-action is-danger" title="Delete"><x-admin.icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                </div>

                                <div x-show="editing === {{ $promo->id }}" x-cloak class="mt-4 border-t border-black/5 pt-4">
                                    <form method="POST" action="{{ route('admin.rates.promos.update', $promo) }}" class="grid gap-4 sm:grid-cols-3">
                                        @csrf
                                        @method('PUT')
                                        <x-admin.field label="Code" name="code" required>
                                            <input type="text" name="code" value="{{ old('code', $promo->code) }}" class="input w-full uppercase" required>
                                        </x-admin.field>
                                        <x-admin.field label="Type" name="type" required>
                                            <select name="type" class="input w-full">
                                                <option value="percent" @selected(old('type', $promo->type) === 'percent')>Percent</option>
                                                <option value="fixed" @selected(old('type', $promo->type) === 'fixed')>Fixed amount</option>
                                            </select>
                                        </x-admin.field>
                                        <x-admin.field label="Value" name="value" required>
                                            <input type="number" step="0.01" min="0" name="value" value="{{ old('value', $promo->value) }}" class="input w-full" required>
                                        </x-admin.field>
                                        <x-admin.field label="Valid from" name="valid_from">
                                            <input type="date" name="valid_from" value="{{ old('valid_from', optional($promo->valid_from)->format('Y-m-d')) }}" class="input w-full">
                                        </x-admin.field>
                                        <x-admin.field label="Valid to" name="valid_to">
                                            <input type="date" name="valid_to" value="{{ old('valid_to', optional($promo->valid_to)->format('Y-m-d')) }}" class="input w-full">
                                        </x-admin.field>
                                        <x-admin.field label="Min nights" name="min_nights">
                                            <input type="number" min="1" name="min_nights" value="{{ old('min_nights', $promo->min_nights) }}" class="input w-full">
                                        </x-admin.field>
                                        <x-admin.field label="Usage limit" name="usage_limit">
                                            <input type="number" min="0" name="usage_limit" value="{{ old('usage_limit', $promo->usage_limit) }}" class="input w-full">
                                        </x-admin.field>
                                        <div class="sm:col-span-3 flex flex-wrap items-center gap-6">
                                            <label class="flex items-center gap-3 text-sm font-bold">
                                                <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', $promo->active))>
                                                Active
                                            </label>
                                        </div>
                                        <div class="sm:col-span-3">
                                            <x-admin.field label="Notes" name="notes">
                                                <textarea name="notes" rows="2" class="input w-full">{{ old('notes', $promo->notes) }}</textarea>
                                            </x-admin.field>
                                        </div>
                                        <div class="sm:col-span-3">
                                            <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save promo</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </x-admin.card>

            <x-admin.card title="Add a promo code">
                <form method="POST" action="{{ route('admin.rates.promos.store') }}" class="grid gap-4 sm:grid-cols-3">
                    @csrf
                    <x-admin.field label="Code" name="code" required>
                        <input type="text" name="code" value="{{ old('code') }}" class="input w-full uppercase" required placeholder="WELCOME10">
                    </x-admin.field>
                    <x-admin.field label="Type" name="type" required>
                        <select name="type" class="input w-full">
                            <option value="percent" @selected(old('type') === 'percent')>Percent</option>
                            <option value="fixed" @selected(old('type') === 'fixed')>Fixed amount</option>
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Value" name="value" required>
                        <input type="number" step="0.01" min="0" name="value" value="{{ old('value') }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Valid from" name="valid_from">
                        <input type="date" name="valid_from" value="{{ old('valid_from') }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Valid to" name="valid_to">
                        <input type="date" name="valid_to" value="{{ old('valid_to') }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Min nights" name="min_nights">
                        <input type="number" min="1" name="min_nights" value="{{ old('min_nights', 1) }}" class="input w-full">
                    </x-admin.field>
                    <x-admin.field label="Usage limit" name="usage_limit" hint="Leave blank for unlimited.">
                        <input type="number" min="0" name="usage_limit" value="{{ old('usage_limit') }}" class="input w-full">
                    </x-admin.field>
                    <div class="sm:col-span-3 flex flex-wrap items-center gap-6">
                        <label class="flex items-center gap-3 text-sm font-bold">
                            <input type="checkbox" name="active" value="1" class="h-4 w-4 rounded border-black/20" @checked(old('active', true))>
                            Active
                        </label>
                    </div>
                    <div class="sm:col-span-3">
                        <x-admin.field label="Notes" name="notes">
                            <textarea name="notes" rows="2" class="input w-full">{{ old('notes') }}</textarea>
                        </x-admin.field>
                    </div>
                    <div class="sm:col-span-3">
                        <button type="submit" class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Add promo</button>
                    </div>
                </form>
            </x-admin.card>
        </div>

        {{-- Services price list --}}
        <div x-show="tab === 'services'" x-cloak class="space-y-6">
            <x-admin.card title="Extra services price list" subtitle="Add-on services offered to guests">
                @if ($plan)
                    <form method="POST" action="{{ route('admin.rates.plans.update', $plan) }}"
                          x-data="{ rows: @js($extraServices ?: [['name' => '', 'price' => 0]]) }">
                        @csrf
                        @method('PUT')

                        {{-- Preserve current plan settings --}}
                        <input type="hidden" name="name" value="{{ $plan->name }}">
                        <input type="hidden" name="base_nightly" value="{{ $plan->base_nightly }}">
                        <input type="hidden" name="weekend_nightly" value="{{ $plan->weekend_nightly }}">
                        <input type="hidden" name="cleaning_fee" value="{{ $plan->cleaning_fee }}">
                        <input type="hidden" name="extra_guest_fee" value="{{ $plan->extra_guest_fee }}">
                        <input type="hidden" name="extra_guest_after" value="{{ $plan->extra_guest_after }}">
                        <input type="hidden" name="max_guests" value="{{ $plan->max_guests }}">
                        <input type="hidden" name="tax_percent" value="{{ $plan->tax_percent }}">
                        <input type="hidden" name="long_stay_discount_percent" value="{{ $plan->long_stay_discount_percent }}">
                        <input type="hidden" name="long_stay_min_nights" value="{{ $plan->long_stay_min_nights }}">
                        <input type="hidden" name="currency" value="{{ $plan->currency }}">
                        <input type="hidden" name="is_default" value="{{ $plan->is_default ? '1' : '0' }}">
                        <input type="hidden" name="active" value="{{ $plan->active ? '1' : '0' }}">
                        <input type="hidden" name="notes" value="{{ $plan->notes }}">

                        <div class="space-y-3">
                            <template x-for="(row, index) in rows" :key="index">
                                <div class="flex items-center gap-3">
                                    <input type="text" name="extra_services[name][]" x-model="row.name" class="input w-full" placeholder="Airport transfer">
                                    <input type="number" step="0.01" min="0" name="extra_services[price][]" x-model="row.price" class="input w-40" placeholder="0.00">
                                    <button type="button" class="icon-action is-danger" title="Remove" @click="rows.splice(index, 1)">
                                        <x-admin.icon name="trash" class="h-4 w-4" />
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div class="mt-4 flex items-center gap-2">
                            <button type="button" class="btn btn-ink-outline" @click="rows.push({ name: '', price: 0 })"><x-admin.icon name="plus" class="h-4 w-4" /> Add service</button>
                            <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> Save price list</button>
                        </div>
                    </form>
                @else
                    <p class="text-sm text-amber-700">Create a rate plan first to manage the services price list.</p>
                @endif
            </x-admin.card>
        </div>

        {{-- History --}}
        <div x-show="tab === 'history'" x-cloak>
            <x-admin.card title="Rate change history" subtitle="Last 30 changes" :padding="'p-0'">
                @if ($histories->isEmpty())
                    <div class="p-6"><x-admin.empty icon="clipboard" title="No history yet" text="Rate changes will be logged here." /></div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                                <tr>
                                    <th class="px-5 py-3 font-bold">When</th>
                                    <th class="px-5 py-3 font-bold">Field</th>
                                    <th class="px-5 py-3 text-right font-bold">From</th>
                                    <th class="px-5 py-3 text-right font-bold">To</th>
                                    <th class="px-5 py-3 font-bold">By</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                @foreach ($histories as $entry)
                                    <tr class="transition hover:bg-sand/60">
                                        <td class="px-5 py-3 text-ink/70">{{ $entry->created_at->format('j M Y H:i') }}</td>
                                        <td class="px-5 py-3"><span class="chip">{{ $entry->field }}</span></td>
                                        <td class="px-5 py-3 text-right font-mono text-xs text-ink/70">{{ $formatRate($entry->field, $entry->old_value) }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ $formatRate($entry->field, $entry->new_value) }}</td>
                                        <td class="px-5 py-3 text-ink/70">{{ $entry->user->name ?? 'System' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-admin.card>
        </div>
    </div>
@endsection
