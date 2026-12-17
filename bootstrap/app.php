<?php

use App\Http\Middleware\SetLocaleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/localizing.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('web', [SetLocaleMiddleware::class]);

        $middleware->redirectGuestsTo(
            fn(Request $request) => route('localized.login', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ])
        );

        $middleware->redirectUsersTo(
            fn(Request $request) => route('localized.home', [
                'locale' => $request->route('locale') ?? app()->getLocale(),
            ])
        );
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
