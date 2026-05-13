<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * Handles multiple guards (visitor, admin) with safe fallback.
     */
    protected function redirectTo($request)
    {
        if ($request->expectsJson()) {
            return null; // API requests return 401
        }

        // Visitor routes
        if ($request->is('visitor') || $request->is('visitor/*')) {
            return route('visitor.login');
        }

        // Admin routes
        if ($request->is('admin') || $request->is('admin/*')) {
            return route('admin.login');
        }

        // Safe fallback (avoid undefined route errors)
        return route('visitor.login');
    }
}