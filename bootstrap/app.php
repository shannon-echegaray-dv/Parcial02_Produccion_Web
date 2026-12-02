<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn (Request $request) => $request->user()?->puedeAdministrar()
            ? route('admin.dashboard')
            : route('home'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
        $exceptions->render(function (AccessDeniedHttpException $exception, Request $request): ?RedirectResponse {
            if (! $request->isMethod('GET') || ! $request->routeIs('admin.*') || $request->expectsJson() || ! $request->user()) {
                return null;
            }

            // Sin acceso al panel: al sitio; con acceso pero sin esa sección: al inicio del panel.
            return $request->user()->puedeAdministrar()
                ? to_route('admin.dashboard')->with('error', 'Tu perfil no tiene acceso a esa sección.')
                : to_route('home')->with('error', 'Tu cuenta no tiene acceso al panel de administración.');
        });
    })->create();
