<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'authenticated-user' => \App\Http\Middleware\RedirectIfAdminAuthenticated::class,
            'analytics' => \App\Http\Middleware\TrackAnalytics::class,
            'role' => \App\Http\Middleware\CheckRole::class,
            'update-last-seen' => \App\Http\Middleware\UpdateLastSeen::class,
            'set-locale' => \App\Http\Middleware\SetLocale::class,
        ]);

        $middleware->prependToGroup('web', \App\Http\Middleware\SetLocale::class);
        $middleware->prependToGroup('web', \App\Http\Middleware\UpdateLastSeen::class);
    })
    ->withProviders([
        App\Providers\ViewServiceProvider::class, 
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        // Optional: customize exception handling
    })
    ->create();
