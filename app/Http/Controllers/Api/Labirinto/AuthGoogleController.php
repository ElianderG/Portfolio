<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Exceptions\LabirintoException;
use App\Http\Controllers\Controller;
use App\Services\Labirinto\ContasDoJogo;
use App\Services\Labirinto\VerificadorGoogle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthGoogleController extends Controller
{
    public function __invoke(Request $request, VerificadorGoogle $google, ContasDoJogo $contas): JsonResponse
    {
        $token = $request->input('token');
        $sub = $google->verificar(is_string($token) ? $token : null);
        if ($sub === null) {
            throw new LabirintoException(401, 'token_invalido');
        }

        return response()->json($contas->entrar($sub));
    }
}
