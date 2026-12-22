<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessaoJogador extends Model
{
    public $timestamps = false;

    protected $table = 'sessoes_jogador';

    protected $fillable = [
        'jogador_id',
        'resumo',
        'expira_em',
    ];

    protected function casts(): array
    {
        return [
            'expira_em' => 'datetime',
        ];
    }

    public function jogador(): BelongsTo
    {
        return $this->belongsTo(Jogador::class);
    }
}
