<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

use App\Models\TipoItem;
use App\Models\Entrega;

class Item extends Model implements AuditableContract
{
    use SoftDeletes;
    use \OwenIt\Auditing\Auditable;

    protected $table = 'item';

    protected $fillable = [
        'foto',
        'tipo_id',
        'nome',
        'descricao',
        'status',
        'data_cadastro',
        'local_achado',
        'latitude',
        'longitude',
        'nome_achador',
        'funcao_achador',
    ];
    
    public function tipo() {
        return $this->belongsTo(TipoItem::class, 'tipo_id');
    }

    public function entrega()
    {
        return $this->hasOne(Entrega::class);
    }
}
