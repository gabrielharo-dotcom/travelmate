<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    protected $fillable = [
        'user_id', 'destino_id', 'descripcion',
        'duracion_dias', 'presupuesto', 'recomendaciones_ia'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }

    public function itinerarios()
    {
        return $this->hasMany(Itinerario::class);
    }
}
