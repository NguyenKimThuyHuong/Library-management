<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NguoiDung;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to ensure the authenticated user is a valid NguoiDung instance.
 * This eliminates the need for repetitive instanceof checks in controllers.
 * 
 * Issue #6 Fix: DRY violation - moved common validation to middleware
 */
class EnsureValidNguoiDung
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!($user instanceof NguoiDung)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Người dùng không hợp lệ hoặc chưa đăng nhập.'
                ], 403);
            }

            abort(403, 'Người dùng không hợp lệ hoặc chưa đăng nhập.');
        }

        return $next($request);
    }
}
