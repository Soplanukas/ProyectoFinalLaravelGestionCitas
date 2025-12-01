<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowPublicRoutes
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Public routes that don't require authentication
        $publicRoutes = [
            '/',
            '/doctors',
            '/appointments/new',
            '/appointments/',
        ];

        // Check if the current path matches any public route pattern
        foreach ($publicRoutes as $publicRoute) {
            if ($request->is($publicRoute) || $request->is($publicRoute . '*')) {
                // Allow the request to pass through without authentication
                return $next($request);
            }
        }

        // For all other routes, continue with normal middleware chain
        return $next($request);
    }
}
