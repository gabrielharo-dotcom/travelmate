<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::create([
            'nombre' => 'Free',
            'precio' => 0,
            'beneficios' => json_encode([
                '5 planificaciones IA por mes',
                '5 reservas por mes'
            ]),
            'limite_ia_por_mes' => 5,
            'limite_reservas' => 5
        ]);

        Plan::create([
            'nombre' => 'Premium',
            'precio' => 29.99,
            'beneficios' => json_encode([
                'Planificaciones IA ilimitadas',
                'Reservas ilimitadas',
                'Atención prioritaria',
                'Descuentos especiales'
            ]),
            'limite_ia_por_mes' => 999,
            'limite_reservas' => 999
        ]);
    }
}
