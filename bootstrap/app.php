<?php

use App\Http\Middleware\BlockMaliciousRequests;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        // health endpoint removed on purpose (less to probe). Re-add `health: '/up'` if a monitor needs it.
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Later prepend() calls run first: headers wrap everything, firewall runs next.
        $middleware->prepend(BlockMaliciousRequests::class);
        $middleware->prepend(SecurityHeaders::class);

        // Rate limit: 90 requests per minute per IP (HTTP 429 when exceeded).
        $middleware->web(append: ['throttle:90,1']);

        // Only trust proxy / host headers you list in .env (prevents IP and Host-header spoofing).
        if ($proxies = env('TRUSTED_PROXIES')) {
            $middleware->trustProxies(at: array_map('trim', explode(',', $proxies)));
        }
        if ($hosts = env('TRUSTED_HOSTS')) {
            $middleware->trustHosts(at: array_map(fn ($h) => '^'.preg_quote(trim($h), '/').'$', explode(',', $hosts)), subdomains: false);
        }
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
