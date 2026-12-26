@extends('admin.layouts.app')

@php
    $isEdit = $expense->exists;
    $action = $isEdit ? route('admin.expenses.update', $expense) : route('admin.expenses.store');
@endphp

@section('title', $isEdit ? 'Edit expense' : 'New expense')
@section('heading', $isEdit ? 'Edit expense · '.$expense->title : 'New expense')
@section('subheading', 'Record a villa cost or purchase')

@section('back')
    <a href="{{ route('admin.expenses.index') }}" class="btn btn-green btn-sm">← All expenses</a>
@endsection

@section('content')
    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($isEdit) @method('PUT') @endif

            <x-admin.card title="Expense details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.field label="Title" name="title" required>
                        <input type="text" name="title" value="{{ old('title', $expense->title) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Category" name="category" required>
                        <select name="category" class="input w-full">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $expense->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Amount" name="amount" required>
                        <input type="number" step="0.01" min="0" name="amount" value="{{ old('amount', $expense->amount) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Currency" name="currency" hint="e.g. USD, TZS.">
                        <input type="text" name="currency" value="{{ old('currency', $expense->currency) }}" class="input w-full uppercase">
                    </x-admin.field>
                    <x-admin.field label="Spent on" name="spent_on" required>
                        <input type="date" name="spent_on" value="{{ old('spent_on', optional($expense->spent_on)->format('Y-m-d')) }}" class="input w-full" required>
                    </x-admin.field>
                    <x-admin.field label="Method" name="method">
                        <select name="method" class="input w-full">
                            <option value="">— none —</option>
                            @foreach ($methods as $key => $label)
                                <option value="{{ $key }}" @selected(old('method', $expense->method) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Supplier" name="supplier_id">
                        <select name="supplier_id" class="input w-full">
                            <option value="">— none —</option>
                            @foreach ($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $expense->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                    </x-admin.field>
                    <x-admin.field label="Reference" name="reference" hint="Receipt or invoice no.">
                        <input type="text" name="reference" value="{{ old('reference', $expense->reference) }}" class="input w-full">
                    </x-admin.field>
                </div>
                <div class="mt-4">
                    <x-admin.field label="Receipt" name="receipt" hint="Photo or PDF, up to 5 MB.">
                        <input type="file" name="receipt" accept="image/*,application/pdf" class="input w-full">
                    </x-admin.field>
                    @if ($expense->receipt_path)
                        <p class="mt-2 text-xs text-ink/45">Current receipt:
                            <a href="{{ asset('storage/'.$expense->receipt_path) }}" target="_blank" rel="noopener" class="font-bold text-brand hover:underline">view file</a>
                        </p>
                    @endif
                </div>
                <div class="mt-4">
                    <x-admin.field label="Notes" name="notes">
                        <textarea name="notes" rows="3" class="input w-full">{{ old('notes', $expense->notes) }}</textarea>
                    </x-admin.field>
                </div>
            </x-admin.card>

            <x-admin.card>
                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-green"><x-admin.icon name="check" class="h-4 w-4" /> {{ $isEdit ? 'Save changes' : 'Record expense' }}</button>
                    <a href="{{ $isEdit ? route('admin.expenses.show', $expense) : route('admin.expenses.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </x-admin.card>
    </form>
@endsection
