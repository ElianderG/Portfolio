<?php

namespace App\Http\Middleware;

use App\Exceptions\LabirintoException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarWebhookRevenueCat
{
    public function handle(Request $request, Closure $next): Response
    {
        $esperado = (string) config('services.labirinto.revenuecat_segredo');
        $recebido = (string) $request->header('Authorization', '');

        if ($esperado === '' || ! hash_equals($esperado, $recebido)) {
            throw new LabirintoException(401, 'segredo_errado');
        }

        return $next($request);
    }
}
