<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * 
     * This middleware should be used AFTER 'auth' middleware.
     * It only checks if the authenticated user has the required role.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Defensive check - auth middleware should have run first
        if (!Auth::check()) {
            abort(401, 'Unauthenticated');
        }

        if (Auth::user()->vaiTro !== $role) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}
