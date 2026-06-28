<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    public function resources()
    {
        return $this->belongsToMany('\App\Models\Resource', 'permissions');
    }
}
