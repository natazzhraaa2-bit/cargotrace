<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!$request->user()) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Unauthenticated.'], 401)
                : redirect()->route('login');
        }

        if (!$request->user()->hasRole($roles)) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Forbidden. Insufficient permissions.'], 403)
                : abort(403, 'Insufficient permissions.');
        }

        if (!$request->user()->is_active) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Your account has been deactivated.'], 403)
                : abort(403, 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
