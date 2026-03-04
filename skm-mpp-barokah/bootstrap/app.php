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
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'dummy' => \App\Http\Middleware\DummyAuth::class,
            'role'  => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // ✅ Standar: session -> auth -> role -> bindings
        $middleware->priority([
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,

            \Illuminate\Auth\Middleware\Authenticate::class,

            \App\Http\Middleware\RoleMiddleware::class,

            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        /**
         * ✅ Tangani 419 / CSRF TokenMismatch (biasanya terjadi saat sesi habis)
         * Agar user langsung diarahkan ke login + pesan yang jelas.
         */
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            return redirect()->route('login')
                ->with('error', 'Sesi login habis. Silakan login kembali.');
        });

    })
    ->create();