@extends('admin.layouts.app')

@section('title', 'Assets')
@section('heading', 'Asset register')
@section('subheading', 'Furniture, appliances, equipment &amp; electronics')

@section('actions')
    <a href="{{ route('admin.assets.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New asset</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, tag or location…" class="input w-full pl-9">
            </div>
            <select name="category" class="input w-auto">
                <option value="">All categories</option>
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="condition" class="input w-auto">
                <option value="">All conditions</option>
                @foreach ($conditions as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['condition'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.assets.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($assets->isEmpty())
            <div class="p-6">
                <x-admin.empty icon="layers" title="No assets found" text="Adjust your filters or add your first asset.">
                    <x-slot:actions><a href="{{ route('admin.assets.create') }}" class="btn btn-green">New asset</a></x-slot:actions>
                </x-admin.empty>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Asset</th>
                            <th class="px-5 py-3 font-bold">Category</th>
                            <th class="px-5 py-3 font-bold">Location</th>
                            <th class="px-5 py-3 font-bold">Condition</th>
                            <th class="px-5 py-3 text-right font-bold">Purchase cost</th>
                            <th class="px-5 py-3 font-bold">Purchased</th>
                            <th class="px-5 py-3 font-bold">Supplier</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($assets as $asset)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.assets.show', $asset) }}" class="font-bold text-ink hover:text-brand">{{ $asset->name }}</a>
                                    <p class="text-xs text-ink/45">
                                        @if ($asset->tag)
                                            <span class="font-mono">{{ $asset->tag }}</span>
                                        @endif
                                        @unless ($asset->active)
                                            · <span class="font-bold text-red-600">Inactive</span>
                                        @endunless
                                    </p>
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $asset->categoryLabel() }}</span></td>
                                <td class="px-5 py-3 text-ink/70">{{ $asset->location ?: '—' }}</td>
                                <td class="px-5 py-3"><x-admin.badge :tone="$asset->conditionTone()">{{ $asset->conditionLabel() }}</x-admin.badge></td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($asset->purchase_cost) }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/60">{{ optional($asset->purchased_on)->format('j M Y') ?: '—' }}</td>
                                <td class="px-5 py-3 text-ink/70">{{ $asset->supplier->name ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.assets.show', $asset) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.assets.edit', $asset) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="return confirm('Delete this asset?')">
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
            <div class="border-t border-black/5 px-5 py-3">{{ $assets->links() }}</div>
        @endif
    </x-admin.card>
@endsection
