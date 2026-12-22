<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Exceptions\LabirintoException;
use App\Http\Controllers\Controller;
use App\Models\Jogador;
use App\Services\Labirinto\ContasDoJogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DiamanteController extends Controller
{
    public function gastar(Request $request, ContasDoJogo $contas): JsonResponse
    {
        $jogador = $request->user();
        if (! $jogador instanceof Jogador) {
            throw new LabirintoException(401, 'sem_sessao');
        }

        Gate::authorize('spend', $jogador);

        $pedido = $request->input('pedido');
        $compra = $request->input('compra');
        if (! is_string($pedido) || ! is_array($compra)) {
            throw new LabirintoException(400, 'pedido_invalido');
        }

        return response()->json($contas->gastar($jogador, $pedido, $compra));
    }
}
