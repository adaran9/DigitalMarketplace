<?php

use App\Http\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\RedirectIfAuthenticated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
             __DIR__.'/../routes/admin.php'
            ],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'guest' => RedirectIfAuthenticated::class,
            'auth' => Authenticate::class,
            'author' => \App\Http\Middleware\EnsureUserIsAuthor::class,
        ]);
        $middleware->web(append: [\App\Http\Middleware\SetLocale::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Business-rule violations behave like validation errors on the related field.
        $exceptions->render(function (\App\Exceptions\Business\BusinessRuleException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'errors' => [$e->field => [$e->getMessage()]]], 422);
            }

            return $e->field === 'default'
                ? back()->with('toast', $e->getMessage())->with('success', $e->getMessage())
                : back()->withInput()->withErrors([$e->field => $e->getMessage()]);
        });
    })->create();
