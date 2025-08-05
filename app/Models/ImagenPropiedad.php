<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImagenPropiedad extends Model
{
    protected $table = 'imagenes_propiedad';

    protected $fillable = [
        'propiedad_id',
        'url'
    ];

    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class , 'propiedad_id');
    }
}
