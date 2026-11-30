<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $table = 'hoteles';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
    ];

    public function habitaciones(): HasMany
    {
        return $this->hasMany(Habitacion::class);
    }
}