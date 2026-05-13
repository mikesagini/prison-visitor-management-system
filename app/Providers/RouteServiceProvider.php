<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Home path for redirects after login.
     */
    public const HOME = '/dashboard';

    /**
     * Define your route model bindings, pattern filters, etc.
     */
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Define the routes for the application.
     */
    public function map(): void
    {
        $this->mapWebRoutes(); // Only call this one method now
        $this->mapAdminRoutes();
    }

    /**
     * Web routes for general users.
     */
    protected function mapWebRoutes(): void
    {
        Route::middleware('web')
            ->group(base_path('routes/web.php')); // Loads web.php including all routes (visitor, admin, etc.)
    }

    /**
     * Admin routes group.
     */
    protected function mapAdminRoutes(): void
    {
        Route::middleware(['web', 'auth', 'role:admin|super-admin'])
            ->prefix('admin')
            ->name('admin.')
            ->group(base_path('routes/admin.php')); // Keep this as it was
    }
}