<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\IsAdminMiddleware; // <-- Dodaj ten import

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Rejestracja aliasu 'admin'
        $middleware->alias([
            'admin' => IsAdminMiddleware::class,
        ]);

        // LogActivity działa dla wszystkich tras webowych
        $middleware->web(App\Http\Middleware\LogActivity::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
