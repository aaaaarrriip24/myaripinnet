<?php

namespace App\Http\Middleware;

use App\Models\PersonalAccessToken;
use Closure;
use Illuminate\Http\Request;

class AuthApi
{
    /**
     * Resolve the bearer token to a user and bind it onto the request.
     */
    public function handle(Request $request, Closure $next)
    {
        $plain = $request->bearerToken();

        if (! $plain) {
            return response()->json(['message' => 'Unauthenticated.', 'errors' => (object) []], 401);
        }

        $token = PersonalAccessToken::with('user')
            ->where('token', hash('sha256', $plain))
            ->first();

        if (! $token || ! $token->user || ! $token->user->is_active) {
            return response()->json(['message' => 'Unauthenticated.', 'errors' => (object) []], 401);
        }

        if ($token->isExpired()) {
            $token->delete();

            return response()->json(['message' => 'Token expired.', 'errors' => (object) []], 401);
        }

        $token->forceFill(['last_used_at' => now()])->save();

        $request->setUserResolver(fn () => $token->user);
        $request->attributes->set('access_token_id', $token->id);

        return $next($request);
    }
}
