<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        abort_if(! $user || $user->status !== 'active', 403, 'Your account is not active.');

        if ($user->isAdmin() || $user->hasRole($roles)) {
            return $next($request);
        }

        abort(403, 'You are not authorized to access this ERP area.');
    }
}
