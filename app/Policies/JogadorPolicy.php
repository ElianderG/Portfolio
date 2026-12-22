<?php

namespace App\Policies;

use App\Models\Jogador;

class JogadorPolicy
{
    public function view(Jogador $atual, Jogador $jogador): bool
    {
        return $atual->is($jogador);
    }

    public function update(Jogador $atual, Jogador $jogador): bool
    {
        return $atual->is($jogador);
    }

    public function spend(Jogador $atual, Jogador $jogador): bool
    {
        return $atual->is($jogador);
    }

    public function delete(Jogador $atual, Jogador $jogador): bool
    {
        return $atual->is($jogador);
    }
}
