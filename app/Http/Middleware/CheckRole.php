<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// ─── CheckRole Middleware ─────────────────────────────────────────────────────
// This middleware is applied to every route group to enforce role-based access.
//
// Usage in routes/web.php:
//   Route::middleware(['auth', 'role:admin'])->group(...)
//   Route::middleware(['auth', 'role:teacher'])->group(...)
//   Route::middleware(['auth', 'role:student'])->group(...)
//
// The string after the colon (e.g. 'admin') is passed as $requiredRole.
// If the logged-in user's role doesn't match, they get a 403 Forbidden page.
// ─────────────────────────────────────────────────────────────────────────────

class CheckRole
{
    public function handle(Request $request, Closure $next, string $requiredRole): Response
    {
        // If the user's role matches what this route requires, let them through
        if ($request->user() && $request->user()->role === $requiredRole) {
            return $next($request);
        }

        // Otherwise, show a 403 Forbidden error with a clear message
        abort(403, "Access denied. This section is for {$requiredRole}s only.");
    }
}
