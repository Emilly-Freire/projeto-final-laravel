<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\TipoItem;

class Item extends Model
{
    protected $table = 'item';
    
    public function tipo() {
        return $this->belongsTo(TipoItem::class, 'tipo_id');
    }
}
