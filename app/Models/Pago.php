<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// App\Models\Pago.php

class Pago extends Model
{
    protected $fillable = [
        'user_id',
        'propiedad_id',
        'reserva_id', // <- Asegúrate de tenerlo aquí
        'paypal_order_id',
        'monto',
        'fecha_inicio',
        'fecha_fin',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function propiedad(): BelongsTo
    {
        return $this->belongsTo(Propiedad::class);
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }
}
