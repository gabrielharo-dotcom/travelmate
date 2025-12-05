<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Campos que se pueden llenar con create() o update()
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'telefono',
        'pais',
        'foto_perfil',
        'fecha_nacimiento',
        'premium_until',
    ];

    /**
     * Campos ocultos al serializar
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts (conversiones automáticas)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'fecha_nacimiento' => 'date',
            'premium_until' => 'datetime',
        ];
    }


    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function viajes()
    {
        return $this->hasMany(Viaje::class);
    }

    public function suscripciones()
    {
        return $this->hasMany(Suscripcion::class);
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function visitas()
    {
        return $this->hasMany(Visita::class);
    }

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function logsAdmin()
    {
        return $this->hasMany(LogAdmin::class, 'admin_id');
    }
}
