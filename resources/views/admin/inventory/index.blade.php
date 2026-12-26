@extends('admin.layouts.app')

@section('title', 'Inventory')
@section('heading', 'Inventory &amp; supplies')
@section('subheading', 'Stock levels, reorder alerts &amp; consumables')

@section('actions')
    <a href="{{ route('admin.inventory.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New item</a>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-3">
        <x-admin.stat label="Total items" :value="$totalItems" icon="box" tone="brand" />
        <x-admin.stat label="Low stock" :value="$lowCount" hint="At or below reorder level" icon="warning" tone="red" />
        <x-admin.stat label="Stock value" :value="money($stockValue)" hint="Quantity × unit cost" icon="coins" tone="green" />
    </div>

    <x-admin.card class="mt-6" :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search item name…" class="input w-full pl-9">
            </div>
            <select name="category" class="input w-auto">
                <option value="">All categories</option>
                @foreach ($categories as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['category'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <label class="flex items-center gap-2 text-sm font-bold">
                <input type="checkbox" name="low" value="1" @checked($filters['low'] ?? null) class="h-4 w-4 rounded border-black/20">
                Low only
            </label>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.inventory.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($items->isEmpty())
            <div class="p-6">
                <x-admin.empty icon="box" title="No inventory items found" text="Adjust your filters or add your first item.">
                    <x-slot:actions><a href="{{ route('admin.inventory.create') }}" class="btn btn-green">New item</a></x-slot:actions>
                </x-admin.empty>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Item</th>
                            <th class="px-5 py-3 font-bold">Category</th>
                            <th class="px-5 py-3 text-right font-bold">On hand</th>
                            <th class="px-5 py-3 text-right font-bold">Reorder</th>
                            <th class="px-5 py-3 text-right font-bold">Unit cost</th>
                            <th class="px-5 py-3 text-right font-bold">Stock value</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($items as $item)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.inventory.show', $item) }}" class="font-bold text-ink hover:text-brand">{{ $item->name }}</a>
                                    <p class="text-xs text-ink/45">{{ $item->supplier->name ?? 'No supplier' }}</p>
                                </td>
                                <td class="px-5 py-3"><span class="chip">{{ $item->categoryLabel() }}</span></td>
                                <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ number_format((float) $item->quantity, 2) }} {{ $item->unit }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs text-ink/60">{{ number_format((float) $item->reorder_level, 2) }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs text-ink">{{ money($item->unit_cost) }}</td>
                                <td class="px-5 py-3 text-right font-mono text-xs font-bold text-ink">{{ money($item->stockValue()) }}</td>
                                <td class="px-5 py-3">
                                    @if ($item->isLow())
                                        <x-admin.badge tone="red">Low</x-admin.badge>
                                    @else
                                        <x-admin.badge tone="green">OK</x-admin.badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.inventory.show', $item) }}" class="icon-action" title="View"><x-admin.icon name="eye" class="h-4 w-4" /></a>
                                        <a href="{{ route('admin.inventory.edit', $item) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        <form method="POST" action="{{ route('admin.inventory.destroy', $item) }}" onsubmit="return confirm('Delete this item and its movements?')">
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
            <div class="border-t border-black/5 px-5 py-3">{{ $items->links() }}</div>
        @endif
    </x-admin.card>
@endsection
