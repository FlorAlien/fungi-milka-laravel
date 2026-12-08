<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\VerificarAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        // registramos el midleware de control de roles para usarlo en las rutas
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'verificar.auth' => VerificarAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
