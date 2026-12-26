<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        $isStaff = $user && $user->active
            && ($user->is_admin || array_key_exists((string) $user->role, config('mis.roles')));

        if (! $isStaff) {
            if ($request->expectsJson()) {
                abort(403);
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
