<?php

use App\Http\Middleware\SetLocale;
use App\Http\Middleware\TrackVisit;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [__DIR__.'/../routes/web.php', __DIR__.'/../routes/admin.php'],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->web(append: [SetLocale::class]);

        $middleware->alias([
            'track-visit' => TrackVisit::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request): string {
            return $request->is('admin', 'admin/*') ? route('admin.login') : route('account.login');
        });

        $middleware->redirectUsersTo(function (Request $request): string {
            return $request->is('admin', 'admin/*') ? route('admin.dashboard') : route('account.index');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
