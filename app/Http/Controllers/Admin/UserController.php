<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->string('role')))
            ->when($request->filled('active'), fn ($q) => $q->where('active', $request->boolean('active')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('email', 'like', $term));
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'roles' => config('mis.roles'),
            'filters' => $request->only('role', 'active', 'q'),
        ]);
    }

    public function roles(): View
    {
        return view('admin.roles.index', [
            'roles' => config('mis.roles'),
            'roleModules' => config('mis.role_modules'),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user,
            'roles' => config('mis.roles'),
            'roleModules' => config('mis.role_modules'),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['role' => 'receptionist', 'active' => true]),
            'roles' => config('mis.roles'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['active'] = $request->boolean('active');
        $data['is_admin'] = $request->boolean('is_admin');

        $user = User::create($data);

        audit_log('user.created', $user, 'Created user '.$user->email.' ('.$user->roleLabel().')');

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User "'.$user->name.'" created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => config('mis.roles'),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        $data['active'] = $request->boolean('active');
        $data['is_admin'] = $request->boolean('is_admin');

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        audit_log('user.updated', $user, 'Updated user '.$user->email);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User "'.$user->name.'" updated.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        audit_log('user.deleted', $user, 'Deleted user '.$user->email);
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User "'.$name.'" removed.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:120'],
            'role' => ['required', Rule::in(array_keys(config('mis.roles')))],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'active' => ['nullable', 'boolean'],
            'is_admin' => ['nullable', 'boolean'],
        ]);
    }
}
