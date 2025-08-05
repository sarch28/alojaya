<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    protected $fillable = [
        'fecha_inicio', 'fecha_fin', 'total', 'estado', 'propiedad_id', 'user_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function propiedad(): BelongsTo
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class);
    }
    public function estadoLegible()
{
    return ucfirst($this->estado); // O traducirlo si lo necesitas
}
}