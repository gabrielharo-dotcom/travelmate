<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Destino;
use App\Models\Reserva;
use App\Models\Viaje;
use App\Models\Venta;
use App\Models\Visita;
use App\Models\Suscripcion;
use App\Models\LogAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas generales
        $totalUsuarios = User::count();
        $totalDestinos = Destino::count();
        $totalReservas = Reserva::count();
        $totalViajes = Viaje::count();

        // Métricas de ventas
        $ventasHoy = Venta::whereDate('created_at', today())->sum('monto');
        $ventasMes = Venta::whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year)
                          ->sum('monto');
        $ventasTotal = Venta::sum('monto');

        // Métricas de visitas
        $visitasHoy = Visita::whereDate('created_at', today())->count();
        $visitasMes = Visita::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();

        // Métricas de suscripciones
        $suscripcionesActivas = Suscripcion::where('activo', true)->count();
        $suscripcionesTotales = Suscripcion::count();

        // Reservas por estado
        $reservasPendientes = Reserva::where('estado', 'pendiente')->count();
        $reservasConfirmadas = Reserva::where('estado', 'confirmada')->count();
        $reservasCanceladas = Reserva::where('estado', 'cancelada')->count();

        // Usuarios nuevos (últimos 7 días)
        $usuariosNuevos = User::where('created_at', '>=', now()->subDays(7))->count();

        // Destinos más populares
        $destinosPopulares = Destino::withCount('reservas')
                                    ->orderBy('reservas_count', 'desc')
                                    ->take(5)
                                    ->get();

        // Ventas por mes (últimos 6 meses)
        $ventasPorMes = Venta::selectRaw('MONTH(created_at) as mes, YEAR(created_at) as año, SUM(monto) as total')
                            ->where('created_at', '>=', now()->subMonths(6))
                            ->groupBy('año', 'mes')
                            ->orderBy('año', 'asc')
                            ->orderBy('mes', 'asc')
                            ->get();

        // Logs recientes de administradores
        $logsRecientes = LogAdmin::with('admin')
                                 ->orderBy('created_at', 'desc')
                                 ->take(10)
                                 ->get();

        // Reservas recientes
        $reservasRecientes = Reserva::with(['usuario', 'destino'])
                                   ->orderBy('created_at', 'desc')
                                   ->take(5)
                                   ->get();

        return view('admin.dashboard', compact(
            'totalUsuarios',
            'totalDestinos',
            'totalReservas',
            'totalViajes',
            'ventasHoy',
            'ventasMes',
            'ventasTotal',
            'visitasHoy',
            'visitasMes',
            'suscripcionesActivas',
            'suscripcionesTotales',
            'reservasPendientes',
            'reservasConfirmadas',
            'reservasCanceladas',
            'usuariosNuevos',
            'destinosPopulares',
            'ventasPorMes',
            'logsRecientes',
            'reservasRecientes'
        ));
    }

    /**
     * Mostrar logs de administradores
     */
    public function logs()
    {
        $logs = LogAdmin::with('admin')
                       ->orderBy('created_at', 'desc')
                       ->paginate(50);

        return view('admin.logs', compact('logs'));
    }
}
