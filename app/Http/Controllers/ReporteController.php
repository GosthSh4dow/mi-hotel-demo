<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Habitacion;
use App\Models\MovimientoCaja;
use App\Models\Pago;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function ocupacion()
    {
        $total = Habitacion::count();
        $porEstado = Habitacion::selectRaw('estado, count(*) as cantidad')->groupBy('estado')->pluck('cantidad', 'estado');
        $porPiso = Habitacion::join('pisos', 'pisos.id', '=', 'habitaciones.piso_id')
            ->selectRaw('pisos.nombre as piso, habitaciones.estado, count(*) as cantidad')
            ->groupBy('pisos.nombre', 'habitaciones.estado')
            ->orderBy('pisos.nombre')->get();
        $porcentaje = $total > 0 ? round(($porEstado['ocupada'] ?? 0) / $total * 100) : 0;
        $activas = Reserva::with(['huesped', 'habitacion', 'detalles.habitacion'])->whereIn('estado', ['confirmada', 'en_curso'])->latest()->get();

        return view('reportes.ocupacion', compact('total', 'porEstado', 'porPiso', 'porcentaje', 'activas'));
    }

    public function ingresos(Request $peticion)
    {
        $desde = $peticion->get('desde', today()->startOfMonth()->toDateString());
        $hasta = $peticion->get('hasta', today()->toDateString());
        $pagos = Pago::with('reserva.huesped')->where('estado', 'pagado')
            ->whereDate('fecha_pago', '>=', $desde)->whereDate('fecha_pago', '<=', $hasta)
            ->orderBy('fecha_pago')->get();
        $porForma = $pagos->groupBy('forma_pago')->map->sum('monto');
        $total = $pagos->sum('monto');

        return view('reportes.ingresos', compact('pagos', 'porForma', 'total', 'desde', 'hasta'));
    }

    public function pdfOcupacion()
    {
        $total = Habitacion::count();
        $porEstado = Habitacion::selectRaw('estado, count(*) as cantidad')->groupBy('estado')->pluck('cantidad', 'estado');
        $porcentaje = $total > 0 ? round(($porEstado['ocupada'] ?? 0) / $total * 100) : 0;
        $activas = Reserva::with(['huesped', 'habitacion', 'detalles.habitacion'])->whereIn('estado', ['confirmada', 'en_curso'])->latest()->get();

        return Pdf::loadView('reportes.pdf_ocupacion', compact('total', 'porEstado', 'porcentaje', 'activas'))->download('reporte-ocupacion.pdf');
    }

    public function pdfIngresos(Request $peticion)
    {
        $desde = $peticion->get('desde', today()->startOfMonth()->toDateString());
        $hasta = $peticion->get('hasta', today()->toDateString());
        $pagos = Pago::with('reserva.huesped')->where('estado', 'pagado')
            ->whereDate('fecha_pago', '>=', $desde)->whereDate('fecha_pago', '<=', $hasta)
            ->orderBy('fecha_pago')->get();
        $total = $pagos->sum('monto');

        return Pdf::loadView('reportes.pdf_ingresos', compact('pagos', 'total', 'desde', 'hasta'))->download('reporte-ingresos.pdf');
    }

    /**
     * Pantalla unificada: ingresos, egresos, habitaciones y contabilidad.
     */
    public function general(Request $peticion)
    {
        return view('reportes.general', $this->datosGeneral($peticion));
    }

    public function pdfGeneral(Request $peticion)
    {
        $datos = $this->datosGeneral($peticion);

        return Pdf::loadView('reportes.pdf_general', $datos)
            ->download('reporte-general-' . $datos['desde']->format('Ymd') . '-' . $datos['hasta']->format('Ymd') . '.pdf');
    }

    /**
     * Excel compatible (.xls con tablas HTML, abre en Excel/LibreOffice).
     */
    public function excelGeneral(Request $peticion)
    {
        $datos = $this->datosGeneral($peticion);
        $contenido = view('reportes.excel_general', $datos)->render();
        // BOM para que Excel respete tildes y eñes.
        $contenido = "\xEF\xBB\xBF" . $contenido;
        $nombre = 'reporte-general-' . $datos['desde']->format('Ymd') . '-' . $datos['hasta']->format('Ymd') . '.xls';

        return response($contenido, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $nombre . '"',
        ]);
    }

    protected function datosGeneral(Request $peticion): array
    {
        $filtros = $peticion->validate([
            'desde' => ['nullable', 'date'],
            'hasta' => ['nullable', 'date', 'after_or_equal:desde'],
        ], [
            'hasta.after_or_equal' => '«Hasta» debe ser posterior o igual a «Desde».',
        ]);

        $desde = isset($filtros['desde']) ? Carbon::parse($filtros['desde'])->startOfDay() : today()->startOfMonth()->startOfDay();
        $hasta = isset($filtros['hasta']) ? Carbon::parse($filtros['hasta'])->endOfDay() : today()->endOfDay();

        // Tope de 366 días para no saturar el reporte.
        if ($desde->diffInDays($hasta) > 366) {
            $desde = $hasta->copy()->subDays(366)->startOfDay();
        }
        $diasRango = (int) ($desde->diffInDays($hasta) + 1);

        // --- Caja: ingresos / egresos del periodo ---
        $movimientos = MovimientoCaja::with(['usuario', 'caja.usuarioApertura', 'pago.reserva.huesped'])
            ->whereBetween('created_at', [$desde, $hasta])
            ->orderBy('created_at')->get();

        $ingresos = $movimientos->where('tipo', 'ingreso');
        $egresos = $movimientos->where('tipo', 'egreso');
        $totalIngresos = (float) $ingresos->sum('monto');
        $totalEgresos = (float) $egresos->sum('monto');
        $balance = $totalIngresos - $totalEgresos;

        $metodos = ['efectivo' => 'Efectivo', 'transferencia' => 'Transferencia', 'qr' => 'QR', 'tarjeta' => 'Tarjeta'];
        $porMetodo = collect($metodos)->map(fn ($etiqueta, $metodo) => [
            'etiqueta' => $etiqueta,
            'ingresos' => (float) $ingresos->where('metodo', $metodo)->sum('monto'),
            'egresos' => (float) $egresos->where('metodo', $metodo)->sum('monto'),
        ]);

        $cobrosReserva = (float) $ingresos->whereNotNull('pago_id')->sum('monto');
        $ingresosManuales = $totalIngresos - $cobrosReserva;

        // Contabilidad por día.
        $porDia = collect();
        for ($fecha = $desde->copy(); $fecha->lte($hasta); $fecha->addDay()) {
            $delDia = $movimientos->filter(fn ($m) => $m->created_at->isSameDay($fecha));
            $porDia->push([
                'fecha' => $fecha->copy(),
                'ingresos' => (float) $delDia->where('tipo', 'ingreso')->sum('monto'),
                'egresos' => (float) $delDia->where('tipo', 'egreso')->sum('monto'),
            ]);
        }
        $maxDia = max(1, (float) $porDia->max(fn ($d) => max($d['ingresos'], $d['egresos'])));

        // Cierres de caja del periodo (diferencias).
        $cierres = Caja::with(['usuarioApertura', 'usuarioCierre'])
            ->where('estado', 'cerrada')
            ->whereBetween('cerrada_en', [$desde, $hasta])
            ->orderBy('cerrada_en')->get();
        $diferencias = (float) $cierres->sum(fn ($c) => (float) $c->diferencia);

        // --- Habitaciones: ocupadas y libres ---
        $ocupadas = Habitacion::with(['piso', 'reservas' => fn ($c) => $c->where('estado', 'en_curso')->with(['huesped', 'detalles'])])
            ->where('estado', 'ocupada')->orderBy('numero')->get();
        $libres = Habitacion::with('piso')
            ->where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->orderBy('numero')->get();
        $porEstadoHab = Habitacion::selectRaw('estado, count(*) as cantidad')->groupBy('estado')->pluck('cantidad', 'estado');
        $totalHab = Habitacion::count();
        $porcentaje = $totalHab > 0 ? round(($porEstadoHab['ocupada'] ?? 0) / $totalHab * 100) : 0;

        // --- Reservas del periodo (llegadas en el rango) ---
        $reservas = Reserva::with(['huesped', 'habitacion', 'detalles.habitacion', 'pagos'])
            ->whereBetween('fecha_ingreso', [$desde->toDateString(), $hasta->toDateString()])
            ->orderBy('fecha_ingreso')->get();
        $reservasTotal = (float) $reservas->sum('total');
        $reservasCobrado = (float) $reservas->sum(fn ($r) => $r->totalPagado());

        // --- Estadísticas del periodo ---
        $diasConMov = $porDia->filter(fn ($d) => $d['ingresos'] > 0 || $d['egresos'] > 0)->count();
        $mejorDia = $porDia->sortByDesc('ingresos')->first();
        $numIngresos = $ingresos->count();
        $numEgresos = $egresos->count();
        $estadisticas = [
            'dias_rango' => $diasRango,
            'dias_con_mov' => $diasConMov,
            'prom_ingresos' => $diasRango > 0 ? $totalIngresos / $diasRango : 0,
            'prom_egresos' => $diasRango > 0 ? $totalEgresos / $diasRango : 0,
            'ticket_promedio' => $numIngresos > 0 ? $totalIngresos / $numIngresos : 0,
            'egreso_promedio' => $numEgresos > 0 ? $totalEgresos / $numEgresos : 0,
            'mejor_dia' => $mejorDia,
            'num_ingresos' => $numIngresos,
            'num_egresos' => $numEgresos,
        ];

        return compact(
            'desde', 'hasta', 'movimientos', 'ingresos', 'egresos',
            'totalIngresos', 'totalEgresos', 'balance', 'porMetodo',
            'cobrosReserva', 'ingresosManuales', 'porDia', 'maxDia',
            'cierres', 'diferencias', 'ocupadas', 'libres',
            'porEstadoHab', 'totalHab', 'porcentaje',
            'reservas', 'reservasTotal', 'reservasCobrado', 'estadisticas'
        );
    }
}
