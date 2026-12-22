<?php

namespace App\Http\Controllers\Api\Labirinto;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class SaudeController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['ok' => true]);
    }
}
