<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'planes'; // ← IMPORTANTE

    protected $fillable = [
        'nombre', 'precio', 'beneficios',
        'limite_ia_por_mes', 'limite_reservas'
    ];

    protected $casts = [
        'beneficios' => 'array'
    ];

    public function suscripciones()
    {
        return $this->hasMany(Suscripcion::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }
}
