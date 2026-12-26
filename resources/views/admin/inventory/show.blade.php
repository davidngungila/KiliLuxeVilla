@extends('admin.layouts.app')

@section('title', 'Inventory · '.$item->name)
@section('heading', $item->name)
@section('subheading', $item->categoryLabel().' · '.$item->unit)

@section('content')
    @if ($item->isLow())
        <div class="mb-5 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <x-admin.icon name="warning" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>Low stock — on hand <strong>{{ number_format((float) $item->quantity, 2) }} {{ $item->unit }}</strong>, at or below the reorder level of {{ number_format((float) $item->reorder_level, 2) }}.</p>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Stock movements" :subtitle="$item->movements->count().' recorded'">
                @forelse ($item->movements as $movement)
                    <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-ink">{{ $movement->typeLabel() }} · {{ number_format((float) $movement->quantity, 2) }} {{ $item->unit }}</p>
                            <p class="text-xs text-ink/45">{{ $movement->created_at->format('j M Y H:i') }}{{ $movement->user ? ' · '.$movement->user->name : '' }}{{ $movement->reference ? ' · '.$movement->reference : '' }}</p>
                            @if ($movement->notes)
                                <p class="text-xs text-ink/45">{{ $movement->notes }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 font-mono text-sm font-bold {{ $movement->type === 'out' ? 'text-red-600' : ($movement->type === 'in' ? 'text-brand' : 'text-ink') }}">
                            {{ $movement->type === 'in' ? '+' : ($movement->type === 'out' ? '−' : '=') }}{{ number_format((float) $movement->quantity, 2) }}
                        </span>
                    </div>
                @empty
                    <x-admin.empty icon="box" title="No movements yet" text="Record stock in, out or an adjustment below." />
                @endforelse
            </x-admin.card>

            <x-admin.card title="Add movement">
                <form method="POST" action="{{ route('admin.inventory.movements.store', $item) }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-admin.field label="Type" name="type" required>
                            <select name="type" class="input w-full">
                                <option value="in" @selected(old('type') === 'in')>Stock in</option>
                                <option value="out" @selected(old('type') === 'out')>Stock out</option>
                                <option value="adjust" @selected(old('type') === 'adjust')>Adjustment (set quantity)</option>
                            </select>
                        </x-admin.field>
                        <x-admin.field label="Quantity" name="quantity" required>
                            <input type="number" step="0.01" min="0" name="quantity" value="{{ old('quantity') }}" class="input w-full" required>
                        </x-admin.field>
                        <x-admin.field label="Unit cost" name="unit_cost">
                            <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', $item->unit_cost) }}" class="input w-full">
                        </x-admin.field>
                        <x-admin.field label="Reference" name="reference" hint="Order no. or receipt.">
                            <input type="text" name="reference" value="{{ old('reference') }}" class="input w-full">
                        </x-admin.field>
                    </div>
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="2" class="input w-full">{{ old('notes') }}</textarea>
                    </x-admin.field>
                    <button class="btn btn-green"><x-admin.icon name="plus" class="h-4 w-4" /> Record movement</button>
                </form>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Stock level">
                <p class="font-display text-3xl font-bold text-ink">{{ number_format((float) $item->quantity, 2) }} <span class="text-base font-bold text-ink/50">{{ $item->unit }}</span></p>
                <p class="mt-1 text-sm text-ink/55">Reorder level {{ number_format((float) $item->reorder_level, 2) }}</p>
                <div class="mt-3">
                    @if ($item->isLow())
                        <x-admin.badge tone="red">Low stock</x-admin.badge>
                    @else
                        <x-admin.badge tone="green">In stock</x-admin.badge>
                    @endif
                </div>
            </x-admin.card>

            <x-admin.card title="Details">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Category</dt><dd class="font-bold">{{ $item->categoryLabel() }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Supplier</dt><dd class="font-bold">{{ $item->supplier->name ?? '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Unit cost</dt><dd class="font-bold">{{ money($item->unit_cost) }}</dd></div>
                    <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Stock value</dt><dd class="font-display font-bold">{{ money($item->stockValue()) }}</dd></div>
                </dl>
                @if ($item->notes)
                    <p class="mt-3 rounded-xl bg-sand px-3 py-2 text-sm text-ink/70">{{ $item->notes }}</p>
                @endif
                <div class="mt-4 flex items-center gap-2">
                    <a href="{{ route('admin.inventory.edit', $item) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                </div>
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.inventory.destroy', $item) }}" onsubmit="return confirm('Delete this item and its movements?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete item</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
