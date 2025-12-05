<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destino extends Model
{
    protected $fillable = [
        'nombre', 'pais', 'categoria', 'descripcion',
        'precio', 'puntuacion', 'imagen_principal', 'estado'
    ];

    public function fotos()
    {
        return $this->hasMany(DestinoFoto::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }
}
