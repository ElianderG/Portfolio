<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class GarantirContaDoJogo
{
    public function handle(Request $request, Closure $next): Response
    {
        Gate::forUser($request->user())->authorize('usar-conta-do-jogo');

        return $next($request);
    }
}
