<?php

namespace App\Services\Labirinto;

class Catalogo
{
    public const RECOMPENSA_DIAMANTES = 5;

    public const RECOMPENSA_MOEDAS = 30;

    public const REVIVER = 3;

    /** @var array<string, int> */
    public const PRODUTOS = [
        'cao' => 2,
        'sinalizador' => 1,
        'prancha' => 1,
        'kit' => 3,
        'colete' => 4,
        'vida1' => 3,
        'vida3' => 8,
        'moedas50' => 5,
        'moedas150' => 12,
    ];

    /** @var array<string, int> */
    public const SKINS = [
        'rui' => 10,
        'nina' => 10,
        'theo' => 10,
        'mia' => 10,
        'aisha' => 30,
        'iris' => 30,
        'kai' => 30,
        'luna' => 30,
        'sakura' => 30,
        'vera' => 30,
    ];

    /** @var array<string, int> */
    public const PACOTES = [
        'd10' => 10,
        'd55' => 55,
        'd120' => 120,
    ];

    public static function preco(string $tipo, ?string $id): ?int
    {
        return match ($tipo) {
            'reviver' => self::REVIVER,
            'produto' => self::PRODUTOS[$id] ?? null,
            'skin' => self::SKINS[$id] ?? null,
            default => null,
        };
    }
}
