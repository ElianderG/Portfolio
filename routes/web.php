<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LabirintoMinadoExclusaoController;
use App\Http\Controllers\LabirintoMinadoPoliticaController;
use App\Http\Controllers\LabirintoMinadoTermosController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/projetos/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/labirintominado/politica', LabirintoMinadoPoliticaController::class)->name('labirintominado.privacy');
Route::get('/labirintominado/termos', LabirintoMinadoTermosController::class)->name('labirintominado.terms');
Route::get('/labirintominado/apagar-conta', LabirintoMinadoExclusaoController::class)->name('labirintominado.delete-account');
