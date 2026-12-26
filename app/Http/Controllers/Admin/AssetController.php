<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\MaintenanceTask;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $assets = Asset::with('supplier')
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('condition'), fn ($q) => $q->where('condition', $request->string('condition')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('tag', 'like', $term)
                    ->orWhere('location', 'like', $term));
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.assets.index', [
            'assets' => $assets,
            'categories' => config('mis.asset_categories'),
            'conditions' => config('mis.asset_conditions'),
            'filters' => $request->only('category', 'condition', 'q'),
        ]);
    }

    public function create(): View
    {
        return view('admin.assets.form', [
            'asset' => new Asset(['category' => 'equipment', 'condition' => 'good', 'active' => true]),
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.asset_categories'),
            'conditions' => config('mis.asset_conditions'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $asset = Asset::create($this->validated($request));
        audit_log('asset.created', $asset, 'Created asset '.$asset->name);

        return redirect()->route('admin.assets.show', $asset)
            ->with('success', 'Asset created.');
    }

    public function show(Asset $asset): View
    {
        $asset->load('supplier');

        return view('admin.assets.show', [
            'asset' => $asset,
            'maintenance' => MaintenanceTask::where('asset_id', $asset->id)->latest()->get(),
        ]);
    }

    public function edit(Asset $asset): View
    {
        return view('admin.assets.form', [
            'asset' => $asset,
            'suppliers' => Supplier::orderBy('name')->get(),
            'categories' => config('mis.asset_categories'),
            'conditions' => config('mis.asset_conditions'),
        ]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $asset->update($this->validated($request, $asset));
        audit_log('asset.updated', $asset, 'Updated asset '.$asset->name);

        return redirect()->route('admin.assets.show', $asset)
            ->with('success', 'Asset updated.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $name = $asset->name;
        audit_log('asset.deleted', $asset, 'Deleted asset '.$name);
        $asset->delete();

        return redirect()->route('admin.assets.index')
            ->with('success', 'Asset '.$name.' deleted.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request, ?Asset $asset = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:255', Rule::unique('assets', 'tag')->ignore($asset?->id)],
            'category' => ['required', Rule::in(array_keys(config('mis.asset_categories')))],
            'location' => ['nullable', 'string', 'max:255'],
            'condition' => ['required', Rule::in(array_keys(config('mis.asset_conditions')))],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'purchased_on' => ['nullable', 'date'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'warranty_until' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['purchase_cost'] = $data['purchase_cost'] ?? 0;
        $data['active'] = $request->boolean('active');

        return $data;
    }
}
