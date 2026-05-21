<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 * Unit III — Controller Middleware
 *
 * Restricts access to admin-only routes.
 * Register in app/Http/Kernel.php as 'admin' => AdminMiddleware::class
 */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            return redirect()->route('home')
                ->with('error', 'You do not have permission to access the admin area.');
        }

        return $next($request);
    }
}
