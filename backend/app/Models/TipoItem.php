<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Item;

class TipoItem extends Model
{
    protected $table = 'tipo_item';
    
    public function itens() {
        return $this->hasMany(Item::class, 'tipo_id');
    }
}
