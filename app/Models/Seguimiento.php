<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seguimiento extends Model
{
    // Laravel pluraliza en inglés ("seguimientos" -> "seguimientoses"),
    // por eso indicamos la tabla explícitamente.
    protected $table = 'seguimientos';

    protected $fillable = [
        'cliente_id',
        'titulo',
        'detalle',
        'fecha_compromiso',
        'estado',
    ];

    protected $casts = [
        'fecha_compromiso' => 'date',
    ];

    // Un seguimiento pertenece a un cliente
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }
}
