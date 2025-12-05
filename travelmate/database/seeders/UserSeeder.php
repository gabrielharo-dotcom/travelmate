<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@travelmate.com',
            'password' => bcrypt('Admin1234'), // cámbialo si quieres
            'role_id' => 1, // admin
            'pais' => 'Perú',
        ]);
    }
}
