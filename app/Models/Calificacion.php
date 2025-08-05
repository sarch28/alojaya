<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calificacion extends Model
{
    protected $table = 'calificaciones'; // ← ¡Esto soluciona el error!

    protected $fillable = ['user_id', 'propiedad_id', 'puntuacion', 'comentario'];

    public function propiedad()
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}