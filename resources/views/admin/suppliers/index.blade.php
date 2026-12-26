@extends('admin.layouts.app')

@section('title', 'Suppliers')
@section('heading', 'Suppliers')
@section('subheading', 'Vendors and service providers')

@section('actions')
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-primary"><x-admin.icon name="plus" class="h-4 w-4" /> New supplier</a>
@endsection

@section('content')
    <x-admin.card :padding="'p-4'">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <div class="relative min-w-[14rem] flex-1">
                <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink/30" />
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search name, phone or email…" class="input w-full pl-9">
            </div>
            <select name="category" class="input w-auto">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ ucfirst($category) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-green"><x-admin.icon name="filter" class="h-4 w-4" /> Filter</button>
            <a href="{{ route('admin.suppliers.index') }}" class="text-xs font-bold text-ink/50 hover:text-ink">Reset</a>
        </form>
    </x-admin.card>

    <x-admin.card class="mt-6" :padding="'p-0'">
        @if ($suppliers->isEmpty())
            <div class="p-6">
                <x-admin.empty icon="truck" title="No suppliers found" text="Adjust your filters or add your first supplier.">
                    <x-slot:actions><a href="{{ route('admin.suppliers.create') }}" class="btn btn-green">New supplier</a></x-slot:actions>
                </x-admin.empty>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-black/5 text-xs uppercase tracking-wide text-ink/45">
                        <tr>
                            <th class="px-5 py-3 font-bold">Supplier</th>
                            <th class="px-5 py-3 font-bold">Category</th>
                            <th class="px-5 py-3 font-bold">Phone</th>
                            <th class="px-5 py-3 font-bold">Email</th>
                            <th class="px-5 py-3 font-bold">Status</th>
                            <th class="px-5 py-3 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @foreach ($suppliers as $supplier)
                            <tr class="transition hover:bg-sand/60">
                                <td class="px-5 py-3">
                                    <p class="font-bold text-ink">{{ $supplier->name }}</p>
                                    <p class="text-xs text-ink/45">{{ $supplier->contact_name ?: '—' }}</p>
                                </td>
                                <td class="px-5 py-3">{{ $supplier->category ? ucfirst($supplier->category) : '—' }}</td>
                                <td class="px-5 py-3 font-mono text-xs text-ink/70">{{ $supplier->phone ?: '—' }}</td>
                                <td class="px-5 py-3 text-ink/70">{{ $supplier->email ?: '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($supplier->active)
                                        <x-admin.badge tone="green">Active</x-admin.badge>
                                    @else
                                        <x-admin.badge tone="ink">Inactive</x-admin.badge>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="icon-action" title="Edit"><x-admin.icon name="edit" class="h-4 w-4" /></a>
                                        <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?')">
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
            <div class="border-t border-black/5 px-5 py-3">{{ $suppliers->links() }}</div>
        @endif
    </x-admin.card>
@endsection
