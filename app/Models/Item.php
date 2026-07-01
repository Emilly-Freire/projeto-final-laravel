<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\TipoItem;
use App\Models\Entrega;

class Item extends Model
{
    protected $table = 'item';
    
    public function tipo() {
        return $this->belongsTo(TipoItem::class, 'tipo_id');
    }

    public function entrega()
    {
        return $this->hasOne(Entrega::class);
    }
}
