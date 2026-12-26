<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HousekeepingTask;
use App\Models\LinenItem;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HousekeepingController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = HousekeepingTask::with(['assignee', 'reservation'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('assigned_to'), fn ($q) => $q->where('assigned_to', $request->integer('assigned_to')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term));
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.housekeeping.index', [
            'tasks' => $tasks,
            'statuses' => config('mis.housekeeping_statuses'),
            'types' => config('mis.housekeeping_types'),
            'cleaners' => $this->cleaners(),
            'linen' => LinenItem::orderBy('category')->orderBy('name')->get(),
            'stats' => [
                'open' => HousekeepingTask::whereNotIn('status', ['ready', 'done'])->count(),
                'dirty' => HousekeepingTask::where('status', 'dirty')->count(),
                'cleaning' => HousekeepingTask::where('status', 'cleaning')->count(),
                'ready' => HousekeepingTask::whereIn('status', ['ready', 'done'])->count(),
            ],
            'filters' => $request->only('status', 'type', 'assigned_to', 'q'),
        ]);
    }

    public function create(): View
    {
        return view('admin.housekeeping.form', $this->formData(new HousekeepingTask([
            'type' => 'cleaning',
            'status' => 'dirty',
            'priority' => 'medium',
        ])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['created_by'] = $request->user()->id;

        $task = HousekeepingTask::create($data);

        audit_log('housekeeping.created', $task, 'Created '.$task->title);

        return redirect()->route('admin.housekeeping.show', $task)
            ->with('success', 'Housekeeping task created.');
    }

    public function show(HousekeepingTask $housekeeping): View
    {
        $housekeeping->load(['assignee', 'reservation']);

        return view('admin.housekeeping.show', [
            'task' => $housekeeping,
            'statuses' => config('mis.housekeeping_statuses'),
            'checklist' => $housekeeping->checklist ?: $this->emptyChecklist(),
            'defaultChecklist' => HousekeepingTask::defaultChecklist(),
        ]);
    }

    public function edit(HousekeepingTask $housekeeping): View
    {
        return view('admin.housekeeping.form', $this->formData($housekeeping));
    }

    public function update(Request $request, HousekeepingTask $housekeeping): RedirectResponse
    {
        $data = $this->validated($request);
        $previousStatus = $housekeeping->status;

        $housekeeping->fill($data);

        if ($data['status'] === 'cleaning' && ! $housekeeping->started_at) {
            $housekeeping->started_at = now();
        }
        if (in_array($data['status'], ['ready', 'done'], true) && ! $housekeeping->completed_at) {
            $housekeeping->completed_at = now();
        }

        $housekeeping->save();

        audit_log('housekeeping.updated', $housekeeping, 'Updated '.$housekeeping->title.' ('.$previousStatus.' → '.$housekeeping->status.')');

        return redirect()->route('admin.housekeeping.show', $housekeeping)
            ->with('success', 'Housekeeping task updated.');
    }

    public function destroy(HousekeepingTask $housekeeping): RedirectResponse
    {
        audit_log('housekeeping.deleted', $housekeeping, 'Deleted '.$housekeeping->title);
        $housekeeping->delete();

        return redirect()->route('admin.housekeeping.index')
            ->with('success', 'Housekeeping task deleted.');
    }

    public function updateStatus(Request $request, HousekeepingTask $housekeeping): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('mis.housekeeping_statuses')))],
            'checklist' => ['nullable', 'array'],
            'checklist.*' => ['boolean'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $housekeeping->status = $data['status'];

        if (isset($data['checklist'])) {
            $housekeeping->checklist = collect(array_keys(HousekeepingTask::defaultChecklist()))
                ->mapWithKeys(fn ($key) => [$key => (bool) ($data['checklist'][$key] ?? false)])
                ->all();
        }

        $photos = $housekeeping->photos ?? [];
        foreach ($request->file('photos', []) as $file) {
            if ($file) {
                $photos[] = $file->store('housekeeping', 'public');
            }
        }
        $housekeeping->photos = $photos;

        if ($data['status'] === 'cleaning' && ! $housekeeping->started_at) {
            $housekeeping->started_at = now();
        }
        if (in_array($data['status'], ['ready', 'done'], true) && ! $housekeeping->completed_at) {
            $housekeeping->completed_at = now();
        }

        $housekeeping->save();

        audit_log('housekeeping.status', $housekeeping, 'Status → '.$data['status']);

        return back()->with('success', 'Task marked as '.$housekeeping->statusLabel().'.');
    }

    public function storeLinen(Request $request): RedirectResponse
    {
        $linen = LinenItem::create($this->validatedLinen($request));

        audit_log('linen.created', $linen, 'Added '.$linen->name);

        return back()->with('success', 'Linen item added.');
    }

    public function updateLinen(Request $request, LinenItem $linen): RedirectResponse
    {
        $linen->update($this->validatedLinen($request));

        audit_log('linen.updated', $linen, 'Updated '.$linen->name);

        return back()->with('success', 'Linen item updated.');
    }

    public function destroyLinen(LinenItem $linen): RedirectResponse
    {
        audit_log('linen.deleted', $linen, 'Deleted '.$linen->name);
        $linen->delete();

        return back()->with('success', 'Linen item deleted.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function formData(?HousekeepingTask $task = null): array
    {
        return [
            'task' => $task ?? new HousekeepingTask,
            'cleaners' => $this->cleaners(),
            'reservations' => Reservation::active()->orderBy('check_in')->get(),
            'types' => config('mis.housekeeping_types'),
            'statuses' => config('mis.housekeeping_statuses'),
            'priorities' => config('mis.maintenance_priorities'),
            'defaultChecklist' => HousekeepingTask::defaultChecklist(),
        ];
    }

    /**
     * @return array<string,mixed>
     */
    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(config('mis.housekeeping_types')))],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(array_keys(config('mis.housekeeping_statuses')))],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'urgent'])],
            'due_date' => ['nullable', 'date'],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
            'reservation_id' => ['nullable', 'integer', 'exists:reservations,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'checklist' => ['nullable', 'array'],
            'checklist.*' => ['boolean'],
        ]);

        $data['checklist'] = collect(array_keys(HousekeepingTask::defaultChecklist()))
            ->mapWithKeys(fn ($key) => [$key => $request->boolean("checklist.$key")])
            ->all();

        return $data;
    }

    /**
     * @return array<string,mixed>
     */
    protected function validatedLinen(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:60'],
            'total' => ['required', 'integer', 'min:0'],
            'in_use' => ['required', 'integer', 'min:0'],
            'in_laundry' => ['required', 'integer', 'min:0'],
            'damaged' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int,\App\Models\User>
     */
    protected function cleaners(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereIn('role', ['housekeeping', 'manager', 'owner'])
            ->where('active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<string,bool>
     */
    protected function emptyChecklist(): array
    {
        return array_fill_keys(array_keys(HousekeepingTask::defaultChecklist()), false);
    }
}
