<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Itinerario extends Model
{
    protected $fillable = [
        'viaje_id', 'dia', 'titulo',
        'descripcion', 'hora_inicio', 'hora_fin'
    ];

    public function viaje()
    {
        return $this->belongsTo(Viaje::class);
    }
}
