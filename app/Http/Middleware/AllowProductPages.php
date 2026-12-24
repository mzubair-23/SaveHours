<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Product pages are on other domains, so they cannot hold a CSRF token.
 * Accept their forms by checking where the browser says they came from.
 */
class AllowProductPages
{
    public function handle(Request $request, Closure $next): Response
    {
        $origin = (string) $request->headers->get('Origin');

        foreach (config('cors.allowed_origins_patterns') as $pattern) {
            if (preg_match($pattern, $origin)) {
                return $next($request);
            }
        }

        abort(403);
    }
}
