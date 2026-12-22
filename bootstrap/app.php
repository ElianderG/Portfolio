<?php

use App\Http\Middleware\GarantirContaDoJogo;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\VerificarWebhookRevenueCat;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
        ]);

        $middleware->alias([
            'webhook.revenuecat' => VerificarWebhookRevenueCat::class,
            'conta.jogo' => GarantirContaDoJogo::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/labirinto/*')) {
                return response()->json(['erro' => 'sem_sessao'], 401);
            }
        });

        $exceptions->render(function (AuthorizationException $e, Request $request) {
            if ($request->is('api/labirinto/*')) {
                return response()->json(['erro' => 'sem_permissao'], 403);
            }
        });
    })->create();
