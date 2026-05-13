<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([

            // ✅ Spatie Permission Middleware
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,

            // ✅ Custom Middlewares
            'auth.visitor' => \App\Http\Middleware\AuthVisitor::class,
            'auth.admin' => \App\Http\Middleware\AdminAuth::class,
            'facility' => \App\Http\Middleware\FacilityMiddleware::class,

        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Optional: you can customize exception handling here
    })
    ->create();