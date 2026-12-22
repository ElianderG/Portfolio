<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class LabirintoMinadoTermosController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('LabirintoMinado/Termos', [
            'updatedAt' => '22 de dezembro de 2026',
        ]);
    }
}
