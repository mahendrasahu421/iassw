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
        // Trust Cloudflare / reverse proxy headers (CF-Connecting-IP, X-Forwarded-For, X-Forwarded-Proto)
        $middleware->trustProxies(at: '*');
        $middleware->prepend(\App\Http\Middleware\BlockSuspiciousIps::class);
        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo(function (\Illuminate\Http\Request $request) {
            $user = $request->user();
            if ($user && in_array($user->role, ['member', 'user'])) {
                return '/members';
            }
            return '/admin';
        });
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);
        $middleware->web(append: [
            \App\Http\Middleware\CheckMaintenanceMode::class,
        ]);
        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/membership/*',
            'membership/webhook/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
