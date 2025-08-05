<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable

{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo', // admin o user
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function favoritos(): BelongsToMany
    {
        return $this->belongsToMany(Propiedad::class, 'favoritos')->withTimestamps();
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function isAdmin()
    {
        return $this->tipo === 'admin';
    }
    public function pagos()
    {
        return $this->hasMany(\App\Models\Pago::class);
    }
}
