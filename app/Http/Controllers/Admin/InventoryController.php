<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $items = InventoryItem::with('supplier')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->boolean('low'), fn ($q) => $q->whereColumn('quantity', '<=', 'reorder_level'))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->string('q').'%'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.inventory.index', [
            'items' => $items,
            'categories' => config('mis.inventory_categories'),
            'filters' => $request->only('category', 'low', 'q'),
            'totalItems' => InventoryItem::count(),
            'lowCount' => InventoryItem::whereColumn('quantity', '<=', 'reorder_level')->count(),
            'stockValue' => InventoryItem::get()->sum(fn (InventoryItem $item) => $item->stockValue()),
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory.form', [
            'item' => new InventoryItem(['category' => 'other', 'unit' => 'piece', 'quantity' => 0, 'reorder_level' => 0, 'unit_cost' => 0]),
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.inventory_categories'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = InventoryItem::create($this->validated($request));
        audit_log('inventory.created', $item, 'Created inventory item '.$item->name);

        return redirect()->route('admin.inventory.show', $item)
            ->with('success', 'Inventory item created.');
    }

    public function show(InventoryItem $inventory): View
    {
        $inventory->load(['movements.user', 'supplier']);

        return view('admin.inventory.show', [
            'item' => $inventory,
        ]);
    }

    public function edit(InventoryItem $inventory): View
    {
        return view('admin.inventory.form', [
            'item' => $inventory,
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.inventory_categories'),
        ]);
    }

    public function update(Request $request, InventoryItem $inventory): RedirectResponse
    {
        $inventory->update($this->validated($request));
        audit_log('inventory.updated', $inventory, 'Updated inventory item '.$inventory->name);

        return redirect()->route('admin.inventory.show', $inventory)
            ->with('success', 'Inventory item updated.');
    }

    public function destroy(InventoryItem $inventory): RedirectResponse
    {
        $name = $inventory->name;
        audit_log('inventory.deleted', $inventory, 'Deleted inventory item '.$name);
        $inventory->movements()->delete();
        $inventory->delete();

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory item '.$name.' deleted.');
    }

    public function storeMovement(Request $request, InventoryItem $inventory): RedirectResponse
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['in', 'out', 'adjust'])],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'reference' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        InventoryMovement::create([
            'inventory_item_id' => $inventory->id,
            'type' => $data['type'],
            'quantity' => $data['quantity'],
            'unit_cost' => $data['unit_cost'] ?? 0,
            'reference' => $data['reference'] ?? null,
            'notes' => $data['notes'] ?? null,
            'user_id' => $request->user()->id,
        ]);

        $inventory->applyMovement($data['type'], (float) $data['quantity']);
        audit_log('inventory.movement', $inventory, $data['type'].' '.$data['quantity'].' '.$inventory->unit);

        return back()->with('success', 'Stock movement recorded.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(config('mis.inventory_categories')))],
            'unit' => ['nullable', 'string', 'max:40'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'reorder_level' => ['nullable', 'numeric', 'min:0'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['unit'] = $data['unit'] ?: 'piece';
        $data['quantity'] = $data['quantity'] ?? 0;
        $data['reorder_level'] = $data['reorder_level'] ?? 0;
        $data['unit_cost'] = $data['unit_cost'] ?? 0;

        return $data;
    }
}
