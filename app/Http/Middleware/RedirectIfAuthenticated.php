<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$guards)
    {
        // Only check guards that are explicitly passed
        $guards = empty($guards) ? [] : $guards;

        foreach ($guards as $guard) {
            if ($guard && Auth::guard($guard)->check()) {
                // Redirect to the appropriate dashboard based on guard
                switch ($guard) {
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    case 'visitor':
                        return redirect()->route('visitor.dashboard');
                }
            }
        }

        // Proceed if no guard is logged in
        return $next($request);
    }
}