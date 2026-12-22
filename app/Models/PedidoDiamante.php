<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoDiamante extends Model
{
    public $timestamps = false;

    public $incrementing = false;

    protected $table = 'pedidos_diamante';

    protected $fillable = [
        'jogador_id',
        'pedido',
        'compra',
    ];
}
