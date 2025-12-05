<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Destino;

class DestinoSeeder extends Seeder
{
    public function run(): void
    {
        Destino::create([
            'nombre' => 'Cusco',
            'pais' => 'Perú',
            'categoria' => 'Cultural',
            'descripcion' => 'Ciudad imperial con Machu Picchu.',
            'precio' => 1800,
            'puntuacion' => 4.8,
            'imagen_principal' => 'cusco.jpg'
        ]);

        Destino::create([
            'nombre' => 'Cancún',
            'pais' => 'México',
            'categoria' => 'Playa',
            'descripcion' => 'Playas paradisíacas y vida nocturna.',
            'precio' => 2400,
            'puntuacion' => 4.6,
            'imagen_principal' => 'cancun.jpg'
        ]);

        Destino::create([
            'nombre' => 'París',
            'pais' => 'Francia',
            'categoria' => 'Romántico',
            'descripcion' => 'La ciudad del amor y la torre Eiffel.',
            'precio' => 3500,
            'puntuacion' => 4.9,
            'imagen_principal' => 'paris.jpg'
        ]);
    }
}
