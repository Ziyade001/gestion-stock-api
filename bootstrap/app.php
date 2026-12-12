<?php

use App\Http\Middleware\EnsurePasswordChanged;
use App\Http\Middleware\EnsureStoreAccess;
use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\Web\EnsureWebPasswordChanged;
use App\Http\Middleware\Web\EnsureWebRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            // Middlewares API
            'role' => EnsureUserHasRole::class,
            'store.access' => EnsureStoreAccess::class,
            'password.changed' => EnsurePasswordChanged::class,

            // Middlewares interface web
            'web.role' => EnsureWebRole::class,
            'web.password.changed' => EnsureWebPasswordChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
