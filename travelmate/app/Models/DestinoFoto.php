<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DestinoFoto extends Model
{
    protected $fillable = ['destino_id', 'url'];

    public function destino()
    {
        return $this->belongsTo(Destino::class);
    }
}
