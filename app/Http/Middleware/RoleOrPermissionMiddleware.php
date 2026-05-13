<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class RoleOrPermissionMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $checks): Response
    {
        $user = Auth::user();

        // If user is not logged in
        if (!$user) {
            return redirect()->route('visitor.login');
        }

        // Convert roles/permissions string to array
        $items = explode('|', $checks);

        foreach ($items as $item) {

            $item = trim($item);

            // Check role OR permission
            if ($user->hasRole($item) || $user->can($item)) {
                return $next($request);
            }
        }

        // Log failed authorization attempt
        Log::warning('Authorization failed', [
            'user_id' => $user->id,
            'roles' => $user->getRoleNames(),
            'permissions' => $user->getAllPermissions()->pluck('name'),
            'required_any_of' => $items,
            'route' => $request->path(),
            'ip' => $request->ip(),
        ]);

        abort(403, 'Unauthorized action.');
    }
}