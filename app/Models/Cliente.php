<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'dni',
        'nombre',
        'apellidos',
        'telefono',
    ];

    public function cuentas():HasMany{
        return $this->hasMany(Cuenta::class);
    }
}
