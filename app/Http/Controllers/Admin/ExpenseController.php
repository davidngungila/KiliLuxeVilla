<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = $this->filtered($request)->paginate(20)->withQueryString();

        $from = $request->date('from');
        $to = $request->date('to');
        $rangeStart = $from ?? CarbonImmutable::now()->startOfMonth();
        $rangeEnd = $to ?? CarbonImmutable::now()->endOfMonth();
        if ($rangeStart->greaterThan($rangeEnd)) {
            [$rangeStart, $rangeEnd] = [$rangeEnd, $rangeStart];
        }

        $rangeExpense = (float) Expense::whereBetween('spent_on', [$rangeStart, $rangeEnd])->sum('amount');
        $rangeIncome = (float) Payment::where('type', '!=', 'refund')
            ->whereBetween('paid_on', [$rangeStart, $rangeEnd])
            ->sum('amount');

        return view('admin.expenses.index', [
            'expenses' => $expenses,
            'categories' => config('mis.expense_categories'),
            'filters' => $request->only('category', 'from', 'to', 'q'),
            'monthTotal' => (float) Expense::whereYear('spent_on', now()->year)->whereMonth('spent_on', now()->month)->sum('amount'),
            'yearTotal' => (float) Expense::whereYear('spent_on', now()->year)->sum('amount'),
            'rangeIncome' => $rangeIncome,
            'rangeExpense' => $rangeExpense,
            'net' => $rangeIncome - $rangeExpense,
            'rangeStart' => $rangeStart,
            'rangeEnd' => $rangeEnd,
            'budgets' => Budget::where('period', $rangeStart->format('Y-m'))->orderBy('category')->get(),
            'actualByCategory' => Expense::whereBetween('spent_on', [$rangeStart, $rangeEnd])
                ->selectRaw('category, sum(amount) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ]);
    }

    public function create(): View
    {
        return view('admin.expenses.form', [
            'expense' => new Expense([
                'category' => 'other',
                'currency' => (string) setting('currency', 'USD'),
                'spent_on' => CarbonImmutable::today(),
            ]),
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.expense_categories'),
            'methods' => config('mis.payment_methods'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('expenses', 'public');
        }
        $data['recorded_by'] = $request->user()->id;

        $expense = Expense::create($data);
        audit_log('expense.created', $expense, 'Created expense '.$expense->title);

        return redirect()->route('admin.expenses.show', $expense)
            ->with('success', 'Expense recorded.');
    }

    public function show(Expense $expense): View
    {
        $expense->load(['supplier', 'recorder']);

        return view('admin.expenses.show', [
            'expense' => $expense,
        ]);
    }

    public function edit(Expense $expense): View
    {
        return view('admin.expenses.form', [
            'expense' => $expense,
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.expense_categories'),
            'methods' => config('mis.payment_methods'),
        ]);
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')->store('expenses', 'public');
        }

        $expense->update($data);
        audit_log('expense.updated', $expense, 'Updated expense '.$expense->title);

        return redirect()->route('admin.expenses.show', $expense)
            ->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $title = $expense->title;
        audit_log('expense.deleted', $expense, 'Deleted expense '.$title);
        $expense->delete();

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Expense '.$title.' deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $expenses = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($expenses) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Title', 'Category', 'Amount', 'Currency', 'Method', 'Supplier', 'Reference']);

            foreach ($expenses as $expense) {
                fputcsv($out, [
                    optional($expense->spent_on)->format('Y-m-d'),
                    $expense->title,
                    $expense->categoryLabel(),
                    $expense->amount,
                    $expense->currency,
                    $expense->method,
                    $expense->supplier->name ?? '',
                    $expense->reference,
                ]);
            }

            fclose($out);
        }, 'expenses-'.now()->format('Y-m-d').'.csv');
    }

    public function pdf(Request $request): Response
    {
        $expenses = $this->filtered($request)->get();

        return Pdf::loadView('admin.expenses.pdf', [
            'expenses' => $expenses,
            'from' => $request->date('from'),
            'to' => $request->date('to'),
            'total' => (float) $expenses->sum('amount'),
        ])->setOption('isPhpEnabled', true)
            ->download('expenses-'.now()->format('Y-m-d').'.pdf');
    }

    public function document(Expense $expense): Response
    {
        $expense->loadMissing('supplier', 'recorder');

        return Pdf::loadView('admin.expenses.document', ['expense' => $expense])
            ->setOption('isPhpEnabled', true)
            ->download('expense-'.$expense->getKey().'.pdf');
    }

    protected function filtered(Request $request): Builder
    {
        return Expense::with('supplier')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('spent_on', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('spent_on', '<=', $request->date('to')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)
                    ->orWhere('reference', 'like', $term));
            })
            ->orderByDesc('spent_on')
            ->orderByDesc('id');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(config('mis.expense_categories')))],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:8'],
            'spent_on' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:60'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'receipt' => ['nullable', 'file', 'max:5120'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['currency'] = $data['currency'] ?: (string) setting('currency', 'USD');
        unset($data['receipt']);

        return $data;
    }
}
