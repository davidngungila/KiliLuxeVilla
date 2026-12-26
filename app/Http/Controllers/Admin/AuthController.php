<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials + ['active' => true], $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'These credentials do not match an active account.'])
                ->onlyInput('email');
        }

        $user = Auth::user();

        if (! $user->is_admin && ! array_key_exists((string) $user->role, config('mis.roles'))) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'This account is not allowed to access the admin area.'])
                ->onlyInput('email');
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $request->session()->regenerate();

        audit_log('login', $user, $user->name . ' signed in');

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        audit_log('logout', $request->user(), 'Signed out');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
