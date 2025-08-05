<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Propiedad extends Model
{
    // Forzar Laravel a usar la tabla 'propiedad' (singular)
    protected $table = 'propiedad';

    protected $fillable = [
        'titulo', 
        'descripcion', 
        'tipo', 
        'ubicacion', 
        'precio', 
        'calificacion', 
        'huespedes', 
        'imagen_principal', 
        'user_id'
    ];

    public function usuariosFavoritos(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favoritos')
                   ->withTimestamps();
    }

    public function imagenes(): HasMany
    {
        return $this->hasMany(ImagenPropiedad::class, 'propiedad_id');
    }

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'servicios_has_propiedades', 'propiedad_id', 'servicios_id');
    }

    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
    public function calificaciones()
{
    return $this->hasMany(Calificacion::class);
}

public function promedioCalificaciones()
{
    return $this->calificaciones()->avg('puntuacion');
}
}
