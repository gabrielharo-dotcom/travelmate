<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $fillable = [
        'user_id', 'monto', 'descripcion',
        'metodo_pago', 'estado', 'referencia_transaccion'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
