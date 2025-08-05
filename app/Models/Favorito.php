<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Favorito extends Pivot
{
    protected $table = 'favoritos';
    protected $fillable = ['user_id', 'propiedad_id'];
}