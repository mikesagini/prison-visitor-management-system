<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Visit;
use App\Observers\VisitObserver;
use Illuminate\Auth\Notifications\ResetPassword;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Register the VisitObserver
        Visit::observe(VisitObserver::class);

        // Override password reset URL (for admin panel)
        ResetPassword::createUrlUsing(function ($user, string $token) {
            return url(route('admin.password.reset', [
                'token' => $token,
                'email' => $user->email,
            ], false));
        });
    }
}