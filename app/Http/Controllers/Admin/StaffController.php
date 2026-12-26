<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\HousekeepingTask;
use App\Models\MaintenanceTask;
use App\Models\SalaryPayment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $staff = User::query()
            ->addSelect(['attendance_count' => Attendance::selectRaw('count(*)')
                ->whereColumn('attendance.user_id', 'users.id')])
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->string('role')))
            ->when($request->filled('active'), fn ($q) => $q->where('active', $request->boolean('active')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term));
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.staff.index', [
            'staff' => $staff,
            'roles' => config('mis.roles'),
            'filters' => $request->only('role', 'active', 'q'),
        ]);
    }

    public function create(): View
    {
        return view('admin.staff.form', [
            'staff' => new User(['role' => 'receptionist', 'active' => true]),
            'roles' => config('mis.roles'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['active'] = $request->boolean('active');
        $data['is_admin'] = $request->boolean('is_admin');

        $staff = User::create($data);

        audit_log('staff.created', $staff, 'Created staff '.$staff->name);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member '.$staff->name.' added.');
    }

    public function show(User $staff): View
    {
        return view('admin.staff.show', [
            'staff' => $staff,
            'roles' => config('mis.roles'),
            'modules' => config('mis.role_modules.'.$staff->role, []),
            'attendance' => Attendance::where('user_id', $staff->id)->orderByDesc('work_date')->limit(30)->get(),
            'salaryPayments' => SalaryPayment::where('user_id', $staff->id)->orderByDesc('paid_on')->get(),
            'housekeeping' => HousekeepingTask::where('assigned_to', $staff->id)->orderByDesc('due_date')->limit(10)->get(),
            'maintenance' => MaintenanceTask::where('assigned_to', $staff->id)->orderByDesc('created_at')->limit(10)->get(),
            'logs' => AuditLog::where('user_id', $staff->id)->latest()->limit(20)->get(),
        ]);
    }

    public function edit(User $staff): View
    {
        return view('admin.staff.form', [
            'staff' => $staff,
            'roles' => config('mis.roles'),
        ]);
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $data = $this->validated($request, $staff);
        $data['active'] = $request->boolean('active');
        $data['is_admin'] = $request->boolean('is_admin');

        $staff->update($data);

        audit_log('staff.updated', $staff, 'Updated staff '.$staff->name);

        return redirect()->route('admin.staff.show', $staff)
            ->with('success', 'Staff member updated.');
    }

    public function destroy(Request $request, User $staff): RedirectResponse
    {
        if ($request->user()->is($staff)) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $staff->name;
        audit_log('staff.deleted', $staff, 'Deleted staff '.$name);
        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Staff member '.$name.' removed.');
    }

    public function storeSalary(Request $request, User $staff): RedirectResponse
    {
        $data = $request->validate([
            'period' => ['required', 'string', 'max:20'],
            'gross' => ['required', 'numeric', 'min:0'],
            'deductions' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'string', 'max:8'],
            'paid_on' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $deductions = (float) ($data['deductions'] ?? 0);

        SalaryPayment::create([
            'user_id' => $staff->id,
            'period' => $data['period'],
            'gross' => $data['gross'],
            'deductions' => $deductions,
            'net' => round((float) $data['gross'] - $deductions, 2),
            'currency' => $data['currency'] ?? setting('currency', 'USD'),
            'paid_on' => $data['paid_on'],
            'method' => $data['method'] ?? null,
            'notes' => $data['notes'] ?? null,
            'recorded_by' => $request->user()->id,
        ]);

        audit_log('staff.salary', $staff, 'Recorded salary for '.$data['period']);

        return back()->with('success', 'Salary payment recorded.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?User $staff = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff?->id)],
            'phone' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(config('mis.roles')))],
            'password' => [$staff ? 'nullable' : 'required', 'string', 'min:8'],
            'active' => ['nullable', 'boolean'],
            'is_admin' => ['nullable', 'boolean'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }
}
