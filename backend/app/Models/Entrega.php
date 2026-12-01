<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

use App\Models\Item;

class Entrega extends Model implements AuditableContract
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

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
}
