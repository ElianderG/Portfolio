<?php

namespace App\Services\Labirinto;

class ProgressoLabirinto
{
    private const ITENS_INICIAIS = [
        'cao' => 2,
        'sinalizador' => 2,
        'prancha' => 1,
        'kit' => 1,
        'colete' => 1,
    ];

    /**
     * Limpa o progresso vindo do aparelho. Diamantes, skins e conta ficam de fora:
     * quem manda neles é o servidor.
     *
     * @param  array<string, mixed>  $dados
     * @return array<string, mixed>
     */
    public static function limpar(array $dados): array
    {
        $limpo = [
            'fase' => 1,
            'tutorial' => 0,
            'idioma' => '',
            'skin' => 'lina',
            'skinsCompradas' => [],
            'moedas' => 0,
            'itens' => self::ITENS_INICIAIS,
            'estoquePronto' => 1,
            'cargas' => 3,
            'desde' => 0,
            'estatisticas' => [
                'vitorias' => 0,
                'explosoes' => 0,
                'desistencias' => 0,
                'revividas' => 0,
                'bombas' => 0,
                'recordeTempo' => 0,
                'recordeRaiz' => 0,
            ],
        ];

        foreach (['fase', 'tutorial', 'moedas', 'cargas', 'desde'] as $chave) {
            if (isset($dados[$chave]) && is_numeric($dados[$chave])) {
                $limpo[$chave] = (int) $dados[$chave];
            }
        }

        if (isset($dados['idioma']) && is_string($dados['idioma'])) {
            $limpo['idioma'] = $dados['idioma'];
        }

        if (isset($dados['skin']) && is_string($dados['skin'])) {
            $limpo['skin'] = $dados['skin'];
        }

        if (isset($dados['itens']) && is_array($dados['itens'])) {
            foreach (self::ITENS_INICIAIS as $item => $padrao) {
                if (isset($dados['itens'][$item]) && is_numeric($dados['itens'][$item])) {
                    $limpo['itens'][$item] = max(0, (int) $dados['itens'][$item]);
                }
            }
        }

        if (isset($dados['estatisticas']) && is_array($dados['estatisticas'])) {
            foreach ($limpo['estatisticas'] as $chave => $padrao) {
                if (isset($dados['estatisticas'][$chave]) && is_numeric($dados['estatisticas'][$chave])) {
                    $limpo['estatisticas'][$chave] = (int) $dados['estatisticas'][$chave];
                }
            }
        }

        return $limpo;
    }
}
