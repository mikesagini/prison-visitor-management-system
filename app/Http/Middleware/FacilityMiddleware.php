<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacilityMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Ensure the visitor is authenticated
        $visitor = Auth::guard('visitor')->user();

        // If the visitor is not authenticated, redirect to login
        if (!$visitor) {
            return redirect()->route('visitor.login');
        }

        // If the visitor doesn't have a facility assigned, redirect to the no-facility page
        if (!$visitor->facility_id) {
            // Prevent redirect loop if already on the no-facility page
            if ($request->is('visitor/no-facility')) {
                return $next($request);
            }

            return redirect()->route('visitor.noFacility');
        }

        // Everything is fine, continue request
        return $next($request);
    }
}