<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $normalizedRoles = array_map(static fn (string $role): string => trim($role), $roles);

        if (!$request->user() || !$request->user()->hasAnyRole($normalizedRoles)) {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}
