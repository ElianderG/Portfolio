<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraJogo extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'compras_jogo';

    protected $primaryKey = 'transacao';

    protected $keyType = 'string';

    protected $fillable = [
        'transacao',
        'jogador_id',
        'diamantes',
        'estornada',
    ];

    protected function casts(): array
    {
        return [
            'diamantes' => 'integer',
            'estornada' => 'boolean',
        ];
    }
}
