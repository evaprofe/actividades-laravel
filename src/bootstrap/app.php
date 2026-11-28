<?php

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
    ->withMiddleware(function (Middleware $middleware): void {
        // Actividad 11: nombre corto para nuestro middleware
        $middleware->alias([
            'admin' => \App\Http\Middleware\EsAdmin::class,
        ]);

        // Actividad 10: en Render la aplicación está detrás de un proxy HTTPS.
        // Sin esto, Laravel genera los enlaces y el CSS con http:// y el navegador los bloquea.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
