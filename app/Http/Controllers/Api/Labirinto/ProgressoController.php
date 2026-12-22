<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Exceptions\LabirintoException;
use App\Http\Controllers\Controller;
use App\Models\Jogador;
use App\Services\Labirinto\ContasDoJogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProgressoController extends Controller
{
    public function show(Request $request, ContasDoJogo $contas): JsonResponse
    {
        $jogador = $this->jogador($request);
        Gate::authorize('view', $jogador);

        return response()->json($contas->progresso($jogador));
    }

    public function update(Request $request, ContasDoJogo $contas): JsonResponse
    {
        $jogador = $this->jogador($request);
        Gate::authorize('update', $jogador);

        $versao = $request->input('versao');
        $dados = $request->input('dados');
        if (! is_numeric($versao) || (int) $versao != $versao || (int) $versao < 0 || ! is_array($dados)) {
            throw new LabirintoException(400, 'pedido_invalido');
        }

        return response()->json($contas->salvar($jogador, (int) $versao, $dados));
    }

    private function jogador(Request $request): Jogador
    {
        $jogador = $request->user();
        if (! $jogador instanceof Jogador) {
            throw new LabirintoException(401, 'sem_sessao');
        }

        return $jogador;
    }
}
