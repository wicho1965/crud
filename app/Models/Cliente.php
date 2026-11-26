<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'empresa',
        'telefono',
        'correo',
        'rubro',
        'notas',
    ];

    // Un cliente tiene muchos seguimientos
    public function seguimientos(): HasMany
    {
        return $this->hasMany(Seguimiento::class);
    }
}
