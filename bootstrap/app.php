<?php

use App\Http\Middleware\EnsureMenuAccess;
use App\Http\Middleware\FixAuthURLsMiddleware;
use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', [SetLocaleMiddleware::class]);
        $middleware->alias([
            'FixAuthURLs' => FixAuthURLsMiddleware::class,
            'menu.access' => EnsureMenuAccess::class,
        ]);

        $middleware->redirectGuestsTo(
            fn(Request $request) => route('login', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ])
        );

        $middleware->redirectUsersTo(
            fn(Request $request) => route('app', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ])
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
