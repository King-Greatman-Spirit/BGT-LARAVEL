<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        if ($role === 'admin' && ! $user->is_admin) {
            abort(403);
        }

        if ($role === 'staff' && ! $user->is_staff) {
            abort(403);
        }

        return $next($request);
    }
}
