<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Redirect to visitor login if not authenticated
        if (!Auth::guard('visitor')->check()) {
            return redirect()
                ->route('visitor.login')
                ->with('error', 'Please login to continue.');
        }

        // Optional role check if your Visitor model uses roles
        $user = Auth::guard('visitor')->user();
        if (method_exists($user, 'hasRole') && !$user->hasRole('visitor')) {
            abort(403, 'Unauthorized. Visitor access only.');
        }

        return $next($request);
    }
}