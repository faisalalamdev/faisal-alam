<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\EnsureSiteIsLive;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\TrackVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__ . '/../routes/web.php',
            __DIR__ . '/../routes/admin.php'
        ],
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth' => Authenticate::class,
            'guest' => RedirectIfAuthenticated::class,
            'site.maintenance' => EnsureSiteIsLive::class,
            'track.visit' => TrackVisit::class,
        ]);

        // The analytics cookie only holds a random id, so it does not need encrypting.
        $middleware->encryptCookies(except: [TrackVisit::VISITOR_COOKIE]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
