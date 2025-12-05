<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = [
        'user_id', 'destino_id',
        'fecha_inicio', 'fecha_fin',
        'precio_total', 'estado'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }
}
