@extends('admin.layouts.app')

@section('title', 'Asset · '.$asset->name)
@section('heading', $asset->name)
@section('subheading', $asset->categoryLabel().($asset->tag ? ' · '.$asset->tag : ''))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Asset details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Category</p>
                        <p class="mt-1"><span class="chip">{{ $asset->categoryLabel() }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Condition</p>
                        <p class="mt-1"><x-admin.badge :tone="$asset->conditionTone()">{{ $asset->conditionLabel() }}</x-admin.badge></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Location</p>
                        <p class="mt-1 font-bold text-ink">{{ $asset->location ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Supplier</p>
                        <p class="mt-1 font-bold text-ink">{{ $asset->supplier->name ?? '—' }}</p>
                    </div>
                </div>
                @if ($asset->notes)
                    <p class="mt-4 rounded-xl bg-sand px-3 py-2 text-sm text-ink/70">{{ $asset->notes }}</p>
                @endif
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.assets.edit', $asset) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                </div>
            </x-admin.card>

            <x-admin.card title="Maintenance history" :subtitle="$maintenance->count().' task(s) on this asset'">
                @forelse ($maintenance as $task)
                    <div class="flex items-center justify-between gap-3 border-b border-black/5 py-3 last:border-0">
                        <div class="min-w-0">
                            <a href="{{ route('admin.maintenance.show', $task) }}" class="truncate text-sm font-bold text-ink hover:text-brand">{{ $task->title }}</a>
                            <p class="text-xs text-ink/45">{{ $task->categoryLabel() }} · {{ $task->created_at->format('j M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <x-admin.badge :tone="$task->priorityTone()">{{ ucfirst($task->priority) }}</x-admin.badge>
                            <x-admin.badge :tone="$task->statusTone()">{{ $task->statusLabel() }}</x-admin.badge>
                        </div>
                    </div>
                @empty
                    <x-admin.empty icon="wrench" title="No maintenance logged" text="No maintenance tasks are linked to this asset." />
                @endforelse
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Value &amp; warranty">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-ink/55">Purchase cost</dt><dd class="font-bold">{{ money($asset->purchase_cost) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Purchased on</dt><dd class="font-bold">{{ optional($asset->purchased_on)->format('j M Y') ?: '—' }}</dd></div>
                    <div class="flex justify-between"><dt class="text-ink/55">Warranty until</dt><dd class="font-bold">{{ optional($asset->warranty_until)->format('j M Y') ?: '—' }}</dd></div>
                    <div class="flex justify-between border-t border-black/5 pt-2"><dt class="font-bold">Status</dt>
                        <dd>@if ($asset->active)<x-admin.badge tone="green">Active</x-admin.badge>@else<x-admin.badge tone="red">Inactive</x-admin.badge>@endif</dd>
                    </div>
                </dl>
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.assets.destroy', $asset) }}" onsubmit="return confirm('Delete this asset?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete asset</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
