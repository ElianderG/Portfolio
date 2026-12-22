<?php

namespace App\Services\Labirinto;

use App\Exceptions\LabirintoException;
use App\Models\CompraJogo;
use App\Models\Jogador;
use App\Models\PedidoDiamante;
use App\Models\SessaoJogador;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContasDoJogo
{
    private const SESSAO_DIAS = 90;

    /** @return array{token: string, conta: string, recompensa: bool, diamantes: int, skins: list<string>} */
    public function entrar(string $googleSub): array
    {
        return DB::transaction(function () use ($googleSub) {
            $resumo = hash('sha256', $googleSub);
            $jogador = Jogador::query()->where('google_resumo', $resumo)->lockForUpdate()->first();
            $recompensa = false;

            if ($jogador === null) {
                $recompensa = DB::table('recompensas_google')->insertOrIgnore(['resumo' => $resumo]) === 1;
                $jogador = Jogador::query()->create([
                    'google_resumo' => $resumo,
                    'diamantes' => $recompensa ? Catalogo::RECOMPENSA_DIAMANTES : 0,
                    'skins' => [],
                    'versao' => 0,
                    'progresso' => null,
                ]);
            }

            SessaoJogador::query()->where('expira_em', '<=', now())->delete();

            $token = Str::random(64);
            SessaoJogador::query()->create([
                'jogador_id' => $jogador->id,
                'resumo' => hash('sha256', $token),
                'expira_em' => now()->addDays(self::SESSAO_DIAS),
            ]);

            return [
                'token' => $token,
                'conta' => $jogador->id,
                'recompensa' => $recompensa,
                ...$this->saldo($jogador),
            ];
        });
    }

    /** @return array{versao: int, dados: array<string, mixed>|null, diamantes: int, skins: list<string>} */
    public function progresso(Jogador $jogador): array
    {
        return [
            'versao' => $jogador->versao,
            'dados' => $jogador->progresso,
            ...$this->saldo($jogador),
        ];
    }

    /**
     * @param  array<string, mixed>  $dados
     * @return array{versao: int}
     */
    public function salvar(Jogador $jogador, int $versao, array $dados): array
    {
        return DB::transaction(function () use ($jogador, $versao, $dados) {
            $atual = Jogador::query()->whereKey($jogador->id)->lockForUpdate()->firstOrFail();
            if ($atual->versao !== $versao) {
                throw new LabirintoException(409, 'versao_antiga', $this->progresso($atual));
            }

            $limpo = ProgressoLabirinto::limpar($dados);
            $limpo['skinsCompradas'] = $atual->skins;
            if (! in_array($limpo['skin'], ['lina', ...$atual->skins], true)) {
                $limpo['skin'] = 'lina';
            }

            $atual->progresso = $limpo;
            $atual->versao = $atual->versao + 1;
            $atual->save();

            return ['versao' => $atual->versao];
        });
    }

    /**
     * @param  array{tipo?: mixed, id?: mixed}  $compra
     * @return array{diamantes: int, skins: list<string>}
     */
    public function gastar(Jogador $jogador, string $pedido, array $compra): array
    {
        $tipo = is_string($compra['tipo'] ?? null) ? $compra['tipo'] : '';
        $id = is_string($compra['id'] ?? null) ? $compra['id'] : null;
        $preco = Catalogo::preco($tipo, $id);
        if ($pedido === '' || strlen($pedido) > 64 || $preco === null) {
            throw new LabirintoException(400, 'pedido_invalido');
        }

        $descricao = json_encode([$tipo, $id ?? '']);

        return DB::transaction(function () use ($jogador, $pedido, $tipo, $id, $preco, $descricao) {
            $atual = Jogador::query()->whereKey($jogador->id)->lockForUpdate()->firstOrFail();
            $feito = PedidoDiamante::query()
                ->where('jogador_id', $atual->id)
                ->where('pedido', $pedido)
                ->first();

            if ($feito !== null) {
                if ($feito->compra !== $descricao) {
                    throw new LabirintoException(409, 'pedido_repetido');
                }

                return $this->saldo($atual);
            }

            $skins = $atual->skins;
            if ($tipo === 'skin') {
                if (in_array($id, $skins, true)) {
                    throw new LabirintoException(409, 'ja_tem', $this->saldo($atual));
                }
                $skins[] = $id;
            }

            if ($atual->diamantes < $preco) {
                throw new LabirintoException(402, 'sem_saldo', $this->saldo($atual));
            }

            $atual->diamantes -= $preco;
            $atual->skins = $skins;
            $atual->save();

            PedidoDiamante::query()->create([
                'jogador_id' => $atual->id,
                'pedido' => $pedido,
                'compra' => $descricao,
            ]);

            return $this->saldo($atual);
        });
    }

    /** @param  array<string, mixed>  $evento */
    public function avisoDeCompra(array $evento): string
    {
        $venda = $evento['transaction_id'] ?? null;
        if (! is_string($venda) || $venda === '') {
            return 'ignorado';
        }

        return DB::transaction(function () use ($evento, $venda) {
            $antes = CompraJogo::query()->whereKey($venda)->lockForUpdate()->first();

            if (($evento['type'] ?? null) === 'NON_RENEWING_PURCHASE') {
                if ($antes !== null) {
                    return 'repetido';
                }

                $pacote = Catalogo::PACOTES[$evento['product_id'] ?? ''] ?? null;
                $ids = array_filter([
                    $evento['app_user_id'] ?? null,
                    $evento['original_app_user_id'] ?? null,
                    ...((array) ($evento['aliases'] ?? [])),
                ], fn ($id) => is_string($id) && $id !== '');

                $jogador = Jogador::query()->whereIn('id', $ids)->lockForUpdate()->first();
                if ($pacote === null || $jogador === null) {
                    return 'sem_dono';
                }

                CompraJogo::query()->create([
                    'transacao' => $venda,
                    'jogador_id' => $jogador->id,
                    'diamantes' => $pacote,
                    'estornada' => false,
                ]);
                $jogador->increment('diamantes', $pacote);

                return 'creditado';
            }

            if (($evento['type'] ?? null) === 'CANCELLATION') {
                if ($antes === null) {
                    CompraJogo::query()->create([
                        'transacao' => $venda,
                        'jogador_id' => null,
                        'diamantes' => 0,
                        'estornada' => true,
                    ]);
                } elseif (! $antes->estornada) {
                    $antes->estornada = true;
                    $antes->save();
                    if ($antes->jogador_id) {
                        Jogador::query()->whereKey($antes->jogador_id)->decrement('diamantes', $antes->diamantes);
                    }
                }

                return 'estornado';
            }

            return 'ignorado';
        });
    }

    public function apagar(Jogador $jogador): void
    {
        DB::transaction(function () use ($jogador) {
            CompraJogo::query()->where('jogador_id', $jogador->id)->update(['jogador_id' => null]);
            $jogador->delete();
        });
    }

    /** @return array{diamantes: int, skins: list<string>} */
    private function saldo(Jogador $jogador): array
    {
        return [
            'diamantes' => $jogador->diamantes,
            'skins' => array_values($jogador->skins ?? []),
        ];
    }
}
