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
        // The push service worker cannot send a CSRF token
        $middleware->validateCsrfTokens(except: ['push/resubscribe', 'push/receipt']);

        // Only behind a known HTTPS proxy (GitHub Codespaces, a load balancer). Leave unset otherwise:
        // trusting forwarded headers from anyone lets visitors fake their IP and dodge rate limits.
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: $proxies === '*' ? '*' : array_map('trim', explode(',', $proxies)));
        }
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
