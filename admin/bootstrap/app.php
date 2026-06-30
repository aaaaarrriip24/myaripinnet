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
            'auth.session' => \App\Http\Middleware\AuthSession::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Backend (engine) errors surface here: expired token -> login,
        // anything else -> a friendly "engine" error page.
        $exceptions->render(function (\App\Exceptions\ApiException $e, $request) {
            if ($e->isUnauthorized()) {
                return redirect()->route('login')->with('error', 'Sesi berakhir, silakan login kembali.');
            }

            return response()->view('errors.engine', ['message' => $e->getMessage()], 502);
        });
    })->create();
