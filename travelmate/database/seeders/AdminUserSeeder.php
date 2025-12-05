<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener el rol de administrador
        $adminRole = Role::where('nombre', 'admin')->first();

        // Verificar si ya existe un usuario con este email
        $existingUser = User::where('email', 'admin@travel.com')->first();

        if ($existingUser) {
            // Actualizar el usuario existente
            $existingUser->update([
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
            ]);
            $this->command->info('Usuario administrador actualizado exitosamente.');
        } else {
            // Crear nuevo usuario administrador
            User::create([
                'name' => 'Administrador',
                'email' => 'admin@travel.com',
                'password' => Hash::make('admin123'),
                'role_id' => $adminRole->id,
                'telefono' => null,
                'pais' => null,
                'fecha_nacimiento' => null,
            ]);
            $this->command->info('Usuario administrador creado exitosamente.');
        }
    }
}
