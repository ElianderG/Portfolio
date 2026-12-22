<?php

use App\Http\Controllers\Api\Labirinto\AuthGoogleController;
use App\Http\Controllers\Api\Labirinto\ContaController;
use App\Http\Controllers\Api\Labirinto\DiamanteController;
use App\Http\Controllers\Api\Labirinto\ProgressoController;
use App\Http\Controllers\Api\Labirinto\RevenueCatController;
use App\Http\Controllers\Api\Labirinto\SaudeController;
use Illuminate\Support\Facades\Route;

Route::prefix('labirinto')->group(function () {
    Route::get('/saude', SaudeController::class);
    Route::post('/auth/google', AuthGoogleController::class)->middleware('throttle:labirinto-login');
    Route::post('/webhooks/revenuecat', RevenueCatController::class)->middleware('webhook.revenuecat');

    Route::middleware(['auth:jogador', 'conta.jogo', 'throttle:labirinto'])->group(function () {
        Route::get('/progresso', [ProgressoController::class, 'show']);
        Route::put('/progresso', [ProgressoController::class, 'update']);
        Route::post('/diamantes/gastar', [DiamanteController::class, 'gastar']);
        Route::delete('/conta', [ContaController::class, 'destroy']);
    });
});
