<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAdmin extends Model
{
    protected $table = 'logs_admin';

    protected $fillable = [
        'admin_id', 'accion', 'detalle', 'fecha'
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
