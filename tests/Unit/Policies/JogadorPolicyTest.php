<?php

namespace Tests\Unit\Policies;

use App\Models\Jogador;
use App\Policies\JogadorPolicy;
use PHPUnit\Framework\TestCase;

class JogadorPolicyTest extends TestCase
{
    public function test_jogador_so_acessa_a_propria_conta(): void
    {
        $policy = new JogadorPolicy;
        $ana = new Jogador;
        $ana->id = '11111111-1111-1111-1111-111111111111';
        $bia = new Jogador;
        $bia->id = '22222222-2222-2222-2222-222222222222';

        foreach (['view', 'update', 'spend', 'delete'] as $acao) {
            $this->assertTrue($policy->{$acao}($ana, $ana));
            $this->assertFalse($policy->{$acao}($ana, $bia));
        }
    }
}
