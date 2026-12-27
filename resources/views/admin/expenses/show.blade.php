@extends('admin.layouts.app')

@section('title', 'Expense · '.$expense->title)
@section('heading', $expense->title)
@section('subheading', $expense->categoryLabel().' · '.optional($expense->spent_on)->format('j M Y'))

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-admin.card title="Expense details">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Amount</p>
                        <p class="mt-1 font-display text-2xl font-bold text-ink">{{ money($expense->amount, $expense->currency) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Category</p>
                        <p class="mt-1"><span class="chip">{{ $expense->categoryLabel() }}</span></p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Spent on</p>
                        <p class="mt-1 font-bold text-ink">{{ optional($expense->spent_on)->format('D, j M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Method</p>
                        <p class="mt-1 font-bold text-ink">{{ $expense->method ? config('mis.payment_methods.'.$expense->method, ucfirst($expense->method)) : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Supplier</p>
                        <p class="mt-1 font-bold text-ink">{{ $expense->supplier->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-ink/45">Reference</p>
                        <p class="mt-1 font-mono text-sm font-bold text-ink">{{ $expense->reference ?: '—' }}</p>
                    </div>
                </div>
                @if ($expense->notes)
                    <p class="mt-4 rounded-xl bg-sand px-3 py-2 text-sm text-ink/70">{{ $expense->notes }}</p>
                @endif
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('admin.expenses.document', $expense) }}" data-no-loader class="btn btn-outline"><x-admin.icon name="download" class="h-4 w-4" /> Download PDF</a>
                    <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-outline"><x-admin.icon name="edit" class="h-4 w-4" /> Edit</a>
                </div>
            </x-admin.card>

            <x-admin.card title="Receipt">
                @if ($expense->receipt_path)
                    @php $ext = strtolower(pathinfo($expense->receipt_path, PATHINFO_EXTENSION)); @endphp
                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true))
                        <img src="{{ asset('storage/'.$expense->receipt_path) }}" alt="Receipt" class="max-h-96 w-auto rounded-xl border border-black/5">
                    @else
                        <a href="{{ asset('storage/'.$expense->receipt_path) }}" target="_blank" rel="noopener" class="btn btn-outline"><x-admin.icon name="file" class="h-4 w-4" /> Open receipt</a>
                    @endif
                @else
                    <x-admin.empty icon="file" title="No receipt attached" text="Attach a photo or PDF when editing this expense." />
                @endif
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Recorded by">
                <p class="text-sm font-bold text-ink">{{ $expense->recorder->name ?? '—' }}</p>
                <p class="text-xs text-ink/50">Added {{ $expense->created_at->format('j M Y H:i') }}</p>
                @if ($expense->updated_at && $expense->updated_at->ne($expense->created_at))
                    <p class="mt-1 text-xs text-ink/50">Updated {{ $expense->updated_at->format('j M Y H:i') }}</p>
                @endif
            </x-admin.card>

            <x-admin.card title="Danger zone">
                <form method="POST" action="{{ route('admin.expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline w-full text-red-600"><x-admin.icon name="trash" class="h-4 w-4" /> Delete expense</button>
                </form>
            </x-admin.card>
        </div>
    </div>
@endsection
