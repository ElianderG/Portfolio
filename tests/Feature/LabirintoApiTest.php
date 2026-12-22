<?php

namespace Tests\Feature;

use App\Models\Jogador;
use App\Models\User;
use App\Services\Labirinto\VerificadorGoogle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class LabirintoApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mock(VerificadorGoogle::class, function ($mock) {
            $mock->shouldReceive('verificar')->andReturnUsing(fn ($token) => is_string($token) && $token !== '' ? $token : null);
        });
    }

    public function call($method, $uri, $parameters = [], $cookies = [], $files = [], $server = [], $content = null)
    {
        $this->app['auth']->forgetGuards();

        return parent::call($method, $uri, $parameters, $cookies, $files, $server, $content);
    }

    public function test_saude_responde_ok(): void
    {
        $this->getJson('/api/labirinto/saude')->assertOk()->assertExactJson(['ok' => true]);
    }

    public function test_returns_401_when_progress_is_requested_without_session(): void
    {
        $this->getJson('/api/labirinto/progresso')
            ->assertUnauthorized()
            ->assertJson(['erro' => 'sem_sessao']);
    }

    public function test_returns_401_when_google_token_is_invalid(): void
    {
        $this->postJson('/api/labirinto/auth/google', ['token' => ''])
            ->assertUnauthorized()
            ->assertJson(['erro' => 'token_invalido']);
    }

    public function test_first_login_grants_reward_only_once_even_after_account_deletion(): void
    {
        $primeiro = $this->entrar('jogadora');
        $this->assertTrue($primeiro['recompensa']);
        $this->assertSame(5, $primeiro['diamantes']);

        $segundo = $this->entrar('jogadora');
        $this->assertFalse($segundo['recompensa']);
        $this->assertSame($primeiro['conta'], $segundo['conta']);

        $this->deleteJson('/api/labirinto/conta', [], $this->bearer($segundo['token']))
            ->assertOk()
            ->assertJson(['ok' => true]);

        $this->getJson('/api/labirinto/progresso', $this->bearer($segundo['token']))
            ->assertUnauthorized();

        $terceiro = $this->entrar('jogadora');
        $this->assertFalse($terceiro['recompensa']);
        $this->assertSame(0, $terceiro['diamantes']);
    }

    public function test_progress_save_ignores_client_diamonds_and_rejects_old_version(): void
    {
        $sessao = $this->entrar('jogadora');
        $auth = $this->bearer($sessao['token']);

        $this->putJson('/api/labirinto/progresso', [
            'versao' => 0,
            'dados' => ['fase' => 4, 'moedas' => 12, 'diamantes' => 9999],
        ], $auth)->assertOk()->assertJson(['versao' => 1]);

        $this->getJson('/api/labirinto/progresso', $auth)
            ->assertOk()
            ->assertJsonPath('dados.fase', 4)
            ->assertJsonPath('dados.moedas', 12)
            ->assertJsonMissingPath('dados.diamantes')
            ->assertJsonPath('diamantes', 5);

        $this->putJson('/api/labirinto/progresso', [
            'versao' => 0,
            'dados' => ['fase' => 1],
        ], $auth)->assertStatus(409)->assertJsonPath('dados.fase', 4);
    }

    public function test_purchase_webhook_credits_once_and_spend_is_idempotent(): void
    {
        $sessao = $this->entrar('jogadora');
        $auth = $this->bearer($sessao['token']);
        $compra = $this->compra($sessao['conta']);

        $this->postJson('/api/labirinto/webhooks/revenuecat', $compra, ['Authorization' => 'errado'])
            ->assertUnauthorized()
            ->assertJson(['erro' => 'segredo_errado']);

        $this->postJson('/api/labirinto/webhooks/revenuecat', $compra, ['Authorization' => 'segredo-de-teste'])
            ->assertOk()
            ->assertJson(['resultado' => 'creditado']);

        $this->postJson('/api/labirinto/webhooks/revenuecat', $compra, ['Authorization' => 'segredo-de-teste'])
            ->assertOk()
            ->assertJson(['resultado' => 'repetido']);

        $this->postJson('/api/labirinto/diamantes/gastar', [
            'pedido' => 'p1',
            'compra' => ['tipo' => 'skin', 'id' => 'aisha'],
        ], $auth)->assertOk()->assertJsonPath('diamantes', 30);

        $this->postJson('/api/labirinto/diamantes/gastar', [
            'pedido' => 'p1',
            'compra' => ['tipo' => 'skin', 'id' => 'aisha'],
        ], $auth)->assertOk()->assertJsonPath('diamantes', 30);

        $this->postJson('/api/labirinto/diamantes/gastar', [
            'pedido' => 'p1',
            'compra' => ['tipo' => 'reviver'],
        ], $auth)->assertStatus(409)->assertJson(['erro' => 'pedido_repetido']);

        $this->postJson('/api/labirinto/diamantes/gastar', [
            'pedido' => 'p2',
            'compra' => ['tipo' => 'skin', 'id' => 'aisha'],
        ], $auth)->assertStatus(409)->assertJson(['erro' => 'ja_tem']);

        $this->postJson('/api/labirinto/webhooks/revenuecat', $this->compra($sessao['conta'], [
            'id' => 'e2',
            'type' => 'CANCELLATION',
        ]), ['Authorization' => 'segredo-de-teste'])->assertOk();

        $this->getJson('/api/labirinto/progresso', $auth)
            ->assertOk()
            ->assertJsonPath('diamantes', -25)
            ->assertJsonPath('skins', ['aisha']);
    }

    public function test_sandbox_purchase_is_ignored(): void
    {
        $sessao = $this->entrar('jogadora');

        $this->postJson('/api/labirinto/webhooks/revenuecat', $this->compra($sessao['conta'], [
            'environment' => 'SANDBOX',
        ]), ['Authorization' => 'segredo-de-teste'])
            ->assertOk()
            ->assertJson(['resultado' => 'teste_ignorado']);

        $this->assertSame(5, Jogador::query()->find($sessao['conta'])->diamantes);
    }

    public function test_gate_usar_conta_do_jogo_accepts_only_jogador(): void
    {
        $this->assertTrue(Gate::forUser(new Jogador)->allows('usar-conta-do-jogo'));
        $this->assertFalse(Gate::forUser(new User)->allows('usar-conta-do-jogo'));
    }

    /** @return array<string, mixed> */
    private function entrar(string $google): array
    {
        return $this->postJson('/api/labirinto/auth/google', ['token' => $google])
            ->assertOk()
            ->json();
    }

    /** @return array<string, string> */
    private function bearer(string $token): array
    {
        return ['Authorization' => 'Bearer '.$token];
    }

    /**
     * @param  array<string, mixed>  $extra
     * @return array<string, mixed>
     */
    private function compra(string $conta, array $extra = []): array
    {
        return [
            'event' => [
                'id' => 'e1',
                'type' => 'NON_RENEWING_PURCHASE',
                'environment' => 'PRODUCTION',
                'transaction_id' => 'GPA.1',
                'product_id' => 'd55',
                'app_user_id' => $conta,
                ...$extra,
            ],
        ];
    }
}
