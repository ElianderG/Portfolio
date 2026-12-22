<?php

namespace App\Providers;

use App\Models\Jogador;
use App\Models\SessaoJogador;
use App\Policies\JogadorPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Auth::viaRequest('jogador-token', function (Request $request) {
            $token = $request->bearerToken();
            if (! is_string($token) || $token === '') {
                return null;
            }

            $sessao = SessaoJogador::query()
                ->with('jogador')
                ->where('resumo', hash('sha256', $token))
                ->where('expira_em', '>', now())
                ->first();

            return $sessao?->jogador;
        });

        Gate::policy(Jogador::class, JogadorPolicy::class);
        Gate::define('usar-conta-do-jogo', fn ($user) => $user instanceof Jogador);

        RateLimiter::for('labirinto-login', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('labirinto', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
