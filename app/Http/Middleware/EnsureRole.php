<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restrict a route to one or more staff roles. The owner always passes (M15).
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || (! $user->isOwner() && ! $user->hasRole(...$roles))) {
            abort(403, 'You do not have permission to access this area.');
        }

        return $next($request);
    }
}
