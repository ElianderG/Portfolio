<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Exceptions\LabirintoException;
use App\Http\Controllers\Controller;
use App\Models\Jogador;
use App\Services\Labirinto\ContasDoJogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ContaController extends Controller
{
    public function destroy(Request $request, ContasDoJogo $contas): JsonResponse
    {
        $jogador = $request->user();
        if (! $jogador instanceof Jogador) {
            throw new LabirintoException(401, 'sem_sessao');
        }

        Gate::authorize('delete', $jogador);
        $contas->apagar($jogador);

        return response()->json(['ok' => true]);
    }
}
