<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jogador extends Model
{
    use HasUuids;

    protected $table = 'jogadores';

    protected $fillable = [
        'google_resumo',
        'diamantes',
        'skins',
        'versao',
        'progresso',
    ];

    protected function casts(): array
    {
        return [
            'diamantes' => 'integer',
            'skins' => 'array',
            'versao' => 'integer',
            'progresso' => 'array',
        ];
    }

    public function sessoes(): HasMany
    {
        return $this->hasMany(SessaoJogador::class);
    }
}
