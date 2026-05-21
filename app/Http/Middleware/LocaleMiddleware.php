<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * LocaleMiddleware
 * Unit IV — Laravel Localization
 *
 * Sets the app locale from the session.
 * Register as global middleware in Kernel.php
 */
class LocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Unit IV — Accessing Session Data
        if (session()->has('locale')) {
            App::setLocale(session('locale'));
        }

        return $next($request);
    }
}
