<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleExtensionCors
{
    public function handle(Request $request, Closure $next): Response
    {
        $allowedOrigins = array_filter(array_map('trim', explode(',', (string) env('EXTENSION_ALLOWED_ORIGINS', '*'))));
        $origin = (string) $request->headers->get('Origin', '*');
        $isAllowed = in_array('*', $allowedOrigins, true) || in_array($origin, $allowedOrigins, true);
        $resolvedOrigin = $isAllowed ? (in_array('*', $allowedOrigins, true) ? '*' : $origin) : '';

        if ($request->getMethod() === 'OPTIONS') {
            $response = response('', 204);
            return $this->applyHeaders($response, $resolvedOrigin);
        }

        $response = $next($request);

        return $this->applyHeaders($response, $resolvedOrigin);
    }

    private function applyHeaders(Response $response, string $origin): Response
    {
        if ($origin !== '') {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Vary', 'Origin');
        }

        $response->headers->set('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
        $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Extension-Token');

        return $response;
    }
}
