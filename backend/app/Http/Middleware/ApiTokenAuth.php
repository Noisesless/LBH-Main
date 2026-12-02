<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ApiTokenAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $bearer = $request->bearerToken();
        if (! $bearer || ! str_contains($bearer, '|')) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        [$tokenId, $plainToken] = explode('|', $bearer, 2);
        if (! ctype_digit($tokenId) || $plainToken === '') {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $record = ApiToken::with('user')->find((int) $tokenId);
        if (! $record || ! $record->user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        if ($record->expires_at && $record->expires_at->isPast()) {
            $record->delete();
            return response()->json(['message' => 'Session expired.'], 401);
        }

        $hashed = hash('sha256', $plainToken);
        if (! hash_equals($record->token, $hashed)) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $record->forceFill(['last_used_at' => now()])->saveQuietly();
        $request->attributes->set('api_token', $record);
        $request->setUserResolver(fn () => $record->user);
        Auth::setUser($record->user);

        return $next($request);
    }
}
