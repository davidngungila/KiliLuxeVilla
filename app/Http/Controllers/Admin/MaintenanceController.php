<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\MaintenanceLog;
use App\Models\MaintenanceTask;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = MaintenanceTask::with(['assignee', 'supplier', 'asset'])
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->when($request->filled('priority'), fn ($q) => $q->where('priority', $request->string('priority')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $today = now()->toDateString();

        return view('admin.maintenance.index', [
            'tasks' => $tasks,
            'categories' => config('mis.maintenance_categories'),
            'priorities' => config('mis.maintenance_priorities'),
            'statuses' => config('mis.maintenance_statuses'),
            'scheduled' => MaintenanceTask::where('scheduled', true)->orderBy('scheduled_date')->get(),
            'overdue' => MaintenanceTask::whereNotNull('due_date')
                ->whereDate('due_date', '<', $today)
                ->whereNotIn('status', ['resolved'])
                ->count(),
            'upcoming' => MaintenanceTask::whereNotNull('scheduled_date')
                ->whereDate('scheduled_date', '>=', $today)
                ->whereDate('scheduled_date', '<=', now()->addDays(30)->toDateString())
                ->count(),
            'filters' => $request->only('category', 'priority', 'status'),
        ]);
    }

    public function create(): View
    {
        return view('admin.maintenance.form', $this->formData(new MaintenanceTask([
            'category' => 'other',
            'priority' => 'medium',
            'status' => 'open',
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photos'] = $this->storePhotos($request, []);
        $data['created_by'] = $request->user()->id;

        $task = MaintenanceTask::create($data);

        audit_log('maintenance.created', $task, 'Created '.$task->title);

        return redirect()->route('admin.maintenance.show', $task)
            ->with('success', 'Maintenance task created.');
    }

    public function show(MaintenanceTask $maintenance): View
    {
        $maintenance->load(['assignee', 'supplier', 'asset', 'logs.user']);

        return view('admin.maintenance.show', [
            'task' => $maintenance,
            'statuses' => config('mis.maintenance_statuses'),
            'assetHistory' => $maintenance->asset_id
                ? MaintenanceTask::where('asset_id', $maintenance->asset_id)
                    ->whereKeyNot($maintenance->getKey())
                    ->orderByDesc('created_at')
                    ->limit(10)
                    ->get()
                : collect(),
        ]);
    }

    public function edit(MaintenanceTask $maintenance): View
    {
        return view('admin.maintenance.form', $this->formData($maintenance));
    }

    public function update(Request $request, MaintenanceTask $maintenance): RedirectResponse
    {
        $data = $this->validated($request);
        $data['photos'] = $this->storePhotos($request, $maintenance->photos ?? []);

        $maintenance->fill($data);

        if ($data['status'] === 'resolved' && ! $maintenance->resolved_at) {
            $maintenance->resolved_at = now();
        }

        $maintenance->save();

        audit_log('maintenance.updated', $maintenance, 'Updated '.$maintenance->title);

        return redirect()->route('admin.maintenance.show', $maintenance)
            ->with('success', 'Maintenance task updated.');
    }

    public function destroy(MaintenanceTask $maintenance): RedirectResponse
    {
        audit_log('maintenance.deleted', $maintenance, 'Deleted '.$maintenance->title);
        $maintenance->delete();

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance task deleted.');
    }

    public function storeLog(Request $request, MaintenanceTask $maintenance): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:2000'],
            'cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        MaintenanceLog::create([
            'maintenance_task_id' => $maintenance->id,
            'action' => $data['action'],
            'note' => $data['note'] ?? null,
            'cost' => $data['cost'] ?? 0,
            'user_id' => auth()->id(),
        ]);

        if (! empty($data['cost']) && $maintenance->status !== 'resolved') {
            $maintenance->actual_cost = (float) $maintenance->actual_cost + (float) $data['cost'];
            $maintenance->save();
        }

        audit_log('maintenance.log', $maintenance, $data['action']);

        return back()->with('success', 'Repair log added.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function formData(?MaintenanceTask $task = null): array
    {
        return [
            'task' => $task ?? new MaintenanceTask,
            'technicians' => $this->technicians(),
            'suppliers' => Supplier::where('active', true)->orderBy('name')->get(),
            'assets' => Asset::where('active', true)->orderBy('name')->get(),
            'categories' => config('mis.maintenance_categories'),
            'priorities' => config('mis.maintenance_priorities'),
            'statuses' => config('mis.maintenance_statuses'),
        ];
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(array_keys(config('mis.maintenance_categories')))],
            'priority' => ['required', Rule::in(array_keys(config('mis.maintenance_priorities')))],
            'status' => ['required', Rule::in(array_keys(config('mis.maintenance_statuses')))],
            'location' => ['nullable', 'string', 'max:255'],
            'asset_id' => ['nullable', 'integer', 'exists:assets,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'actual_cost' => ['nullable', 'numeric', 'min:0'],
            'scheduled' => ['nullable', 'boolean'],
            'scheduled_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $data['scheduled'] = $request->boolean('scheduled');
        $data['estimated_cost'] = $data['estimated_cost'] ?? 0;
        $data['actual_cost'] = $data['actual_cost'] ?? 0;

        return $data;
    }

    /**
     * @param  array<int,string>  $existing
     * @return array<int,string>
     */
    protected function storePhotos(Request $request, array $existing): array
    {
        foreach ($request->file('photos', []) as $file) {
            if ($file) {
                $existing[] = $file->store('maintenance', 'public');
            }
        }

        return $existing;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int,\App\Models\User>
     */
    protected function technicians(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereIn('role', ['maintenance', 'manager', 'owner'])
            ->where('active', true)
            ->orderBy('name')
            ->get();
    }
}
