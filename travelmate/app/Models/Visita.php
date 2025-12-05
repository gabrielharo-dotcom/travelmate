<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visita extends Model
{
    protected $fillable = ['user_id', 'pagina', 'fecha'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
