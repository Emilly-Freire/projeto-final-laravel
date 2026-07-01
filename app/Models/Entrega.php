<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Item;

class Entrega extends Model
{
    protected $table = 'entregas';

    protected $fillable = [
        'item_id',
        'nome_retirante',
        'documento_retirante',
        'data_retirada',
        'funcao_retirante',
        'observacao'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function entrega()
    {
        return $this->hasOne(Entrega::class);
    }
}
