<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Exceptions\LabirintoException;
use App\Http\Controllers\Controller;
use App\Services\Labirinto\ContasDoJogo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RevenueCatController extends Controller
{
    public function __invoke(Request $request, ContasDoJogo $contas): JsonResponse
    {
        $evento = $request->input('event');
        if (! is_array($evento)) {
            throw new LabirintoException(400, 'pedido_invalido');
        }

        if (($evento['environment'] ?? null) !== 'PRODUCTION' && ! config('services.labirinto.aceitar_sandbox')) {
            return response()->json(['resultado' => 'teste_ignorado']);
        }

        $resultado = $contas->avisoDeCompra($evento);
        if ($resultado === 'sem_dono') {
            Log::warning('Compra sem dono', [
                'evento' => $evento['id'] ?? null,
                'transacao' => $evento['transaction_id'] ?? null,
            ]);
        }

        return response()->json(['resultado' => $resultado]);
    }
}
