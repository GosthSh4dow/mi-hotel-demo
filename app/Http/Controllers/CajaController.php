<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\MovimientoCaja;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CajaController extends Controller
{
    public function indice()
    {
        $abierta = Caja::with(['usuarioApertura', 'movimientos' => fn ($c) => $c->latest()])
            ->where('estado', 'abierta')->latest('abierta_en')->first();
        $cerradas = Caja::with(['usuarioApertura', 'usuarioCierre', 'movimientos'])
            ->where('estado', 'cerrada')->latest('cerrada_en')->paginate(10);

        return view('cajas.indice', compact('abierta', 'cerradas'));
    }

    public function abrir(Request $peticion)
    {
        $datos = $peticion->validate([
            'monto_apertura' => ['required', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ]);

        if (Caja::where('estado', 'abierta')->exists()) {
            return back()->with('error', 'Ya hay una caja abierta, ciérrala antes de abrir otra');
        }

        Caja::create([
            'usuario_apertura_id' => auth()->id(),
            'monto_apertura' => $datos['monto_apertura'],
            'estado' => 'abierta',
            'abierta_en' => now(),
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        return redirect()->route('cajas.indice')->with('ok', 'Caja abierta');
    }

    public function mostrar(Caja $caja)
    {
        $caja->load([
            'usuarioApertura',
            'usuarioCierre',
            'movimientos' => fn ($c) => $c->oldest()->with('usuario'),
        ]);
        $esperado = $caja->esperadoEfectivo();

        return view('cajas.mostrar', compact('caja', 'esperado'));
    }

    public function guardarMovimiento(Request $peticion, Caja $caja)
    {
        if ($caja->estado !== 'abierta') {
            return back()->with('error', 'La caja está cerrada, no admite movimientos');
        }

        $datos = $peticion->validate([
            'tipo' => ['required', 'in:ingreso,egreso'],
            'metodo' => ['required', 'in:efectivo,transferencia,tarjeta,qr'],
            'monto' => ['required', 'numeric', 'min:0.01'],
            'concepto' => ['required', 'string', 'max:150'],
            'referencia' => ['nullable', 'string', 'max:100'],
        ]);

        $caja->movimientos()->create([
            'usuario_id' => auth()->id(),
            'tipo' => $datos['tipo'],
            'metodo' => $datos['metodo'],
            'monto' => $datos['monto'],
            'concepto' => $datos['concepto'],
            'referencia' => $datos['referencia'] ?? null,
        ]);

        return back()->with('ok', ucfirst($datos['tipo']) . ' de Bs ' . number_format($datos['monto'], 0) . ' registrado');
    }

    public function cerrar(Request $peticion, Caja $caja)
    {
        if ($caja->estado !== 'abierta') {
            return back()->with('error', 'La caja ya está cerrada');
        }

        $datos = $peticion->validate([
            'monto_cierre' => ['required', 'numeric', 'min:0'],
            'observaciones' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($caja, $datos) {
            $actual = Caja::whereKey($caja->id)->lockForUpdate()->firstOrFail();
            $actual->load('movimientos');
            $esperado = $actual->esperadoEfectivo();

            $nota = trim(($actual->observaciones ? $actual->observaciones . ' | ' : '') . ($datos['observaciones'] ?? ''));

            $actual->update([
                'usuario_cierre_id' => auth()->id(),
                'monto_sistema' => $esperado,
                'monto_cierre' => $datos['monto_cierre'],
                'diferencia' => round((float) $datos['monto_cierre'] - $esperado, 2),
                'estado' => 'cerrada',
                'cerrada_en' => now(),
                'observaciones' => $nota !== '' ? $nota : null,
            ]);
        });

        return redirect()->route('cajas.mostrar', $caja)->with('ok', 'Caja cerrada correctamente');
    }

    public function reporte(Request $peticion)
    {
        return view('cajas.reporte', $this->datosReporte($peticion));
    }

    public function pdfReporte(Request $peticion)
    {
        $datos = $this->datosReporte($peticion);

        return Pdf::loadView('cajas.pdf_reporte', $datos)->download('reporte-caja-' . $datos['inicio']->format('Y-m') . '.pdf');
    }

    public function excelReporte(Request $peticion)
    {
        $datos = $this->datosReporte($peticion);
        $contenido = "\xEF\xBB\xBF" . view('cajas.excel_reporte', $datos)->render();

        return response($contenido, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="reporte-caja-' . $datos['inicio']->format('Y-m') . '.xls"',
        ]);
    }

    protected function datosReporte(Request $peticion): array
    {
        $mesParam = (string) $peticion->get('mes', today()->format('Y-m'));
        try {
            $inicio = Carbon::createFromFormat('Y-m', $mesParam)->startOfMonth();
        } catch (\Exception $e) {
            $inicio = today()->startOfMonth();
            $mesParam = $inicio->format('Y-m');
        }
        $fin = $inicio->copy()->endOfMonth();

        $movimientos = MovimientoCaja::with(['usuario', 'caja.usuarioApertura', 'pago'])
            ->whereBetween('created_at', [$inicio, $fin])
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

        $porDia = collect(range(1, (int) $inicio->daysInMonth))->map(function ($dia) use ($movimientos, $inicio) {
            $fecha = $inicio->copy()->day($dia);
            $delDia = $movimientos->filter(fn ($m) => $m->created_at->isSameDay($fecha));

            return [
                'dia' => $dia,
                'ingresos' => (float) $delDia->where('tipo', 'ingreso')->sum('monto'),
                'egresos' => (float) $delDia->where('tipo', 'egreso')->sum('monto'),
            ];
        });
        $maxDia = max(1, (float) $porDia->max(fn ($d) => max($d['ingresos'], $d['egresos'])));

        $cierres = Caja::with(['usuarioApertura', 'usuarioCierre'])
            ->where('estado', 'cerrada')
            ->whereBetween('cerrada_en', [$inicio, $fin])
            ->orderBy('cerrada_en')->get();
        $diferencias = (float) $cierres->sum(fn ($c) => (float) $c->diferencia);
        $sobrantes = (float) $cierres->filter(fn ($c) => (float) $c->diferencia > 0)->sum(fn ($c) => (float) $c->diferencia);
        $faltantes = (float) $cierres->filter(fn ($c) => (float) $c->diferencia < 0)->sum(fn ($c) => (float) $c->diferencia);

        $nombresMeses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
        $etiquetaMes = $nombresMeses[(int) $inicio->month] . ' ' . $inicio->year;

        return compact(
            'mesParam', 'inicio', 'fin', 'etiquetaMes', 'movimientos', 'totalIngresos', 'totalEgresos',
            'balance', 'porMetodo', 'cobrosReserva', 'ingresosManuales', 'porDia', 'maxDia',
            'cierres', 'diferencias', 'sobrantes', 'faltantes'
        );
    }
}
