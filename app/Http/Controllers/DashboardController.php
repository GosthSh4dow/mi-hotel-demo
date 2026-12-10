<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Pago;
use App\Models\Reserva;

class DashboardController extends Controller
{
    public function inicio()
    {
        $hoy = today();
        $totalHab = Habitacion::count();
        $libres = Habitacion::where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->count();
        $ocupadas = Habitacion::where('estado', 'ocupada')->count();
        $limpieza = Habitacion::where('estado', 'limpieza')->count();
        $porcentaje = $totalHab > 0 ? round($ocupadas / $totalHab * 100) : 0;
        $llegadas = Reserva::whereDate('fecha_ingreso', $hoy)->whereIn('estado', ['pendiente', 'confirmada'])->count();
        $salidas = Reserva::whereDate('fecha_salida', $hoy)->where('estado', 'en_curso')->count();
        $ingresosMes = Pago::where('estado', 'pagado')
            ->whereMonth('fecha_pago', $hoy->month)
            ->whereYear('fecha_pago', $hoy->year)
            ->sum('monto');
        $ultimas = Reserva::with(['huesped', 'habitacion'])->latest()->take(5)->get();
        $enLimpieza = Habitacion::where('estado', 'limpieza')->orderBy('numero')->get();
        $huespedes = Huesped::count();

        return view('tablero.inicio', compact(
            'totalHab', 'libres', 'ocupadas', 'limpieza', 'porcentaje',
            'llegadas', 'salidas', 'ingresosMes', 'ultimas', 'enLimpieza', 'huespedes'
        ));
    }
}
