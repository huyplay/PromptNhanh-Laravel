<?php

namespace App\Http\Middleware;

use App\Models\ExtensionToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthenticateExtensionToken
{
    public function handle(Request $request, Closure $next): mixed
    {
        $rawToken = $this->extractToken($request);

        if ($rawToken === null) {
            return $this->unauthorized();
        }

        $token = ExtensionToken::with('user')
            ->where('token_hash', hash('sha256', $rawToken))
            ->first();

        if (!$token || $token->isExpired()) {
            return $this->unauthorized();
        }

        $token->forceFill(['last_used_at' => now()])->save();
        $request->attributes->set('extension_user', $token->user);

        return $next($request);
    }

    private function extractToken(Request $request): ?string
    {
        $bearer = $request->bearerToken();

        if (is_string($bearer) && $bearer !== '') {
            return $bearer;
        }

        $headerToken = $request->header('X-Extension-Token');

        return is_string($headerToken) && $headerToken !== '' ? $headerToken : null;
    }

    private function unauthorized(): JsonResponse
    {
        return response()->json([
            'message' => 'Unauthenticated extension request.',
        ], 401);
    }
}
