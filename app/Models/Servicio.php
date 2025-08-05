<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    protected $fillable = ['name'];

    public function propiedades(): BelongsToMany
    {
        return $this->belongsToMany(Propiedad::class, 'servicios_has_propiedades', 'servicios_id', 'propiedad_id');
    }
}