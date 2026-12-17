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
    ->withMiddleware(function (Middleware $middleware): void {
        // Render terminates HTTPS at its proxy; trust it so asset() and route() URLs are https://
        $middleware->trustProxies(at: '*');
        $middleware->prepend(\App\Http\Middleware\NoTrailingSlash::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
