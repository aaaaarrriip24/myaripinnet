<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Usage: 'role:admin' or 'role:admin,operator'.
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (! $user || ($roles && ! in_array($user->role, $roles, true))) {
            return response()->json([
                'message' => 'This action requires a higher role.',
                'errors' => (object) [],
            ], 403);
        }

        return $next($request);
    }
}
