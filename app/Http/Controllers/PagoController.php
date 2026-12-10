<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Pago;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PagoController extends Controller
{
    public function indice(Request $peticion)
    {
        $buscar = $peticion->get('buscar');
        $pagos = Pago::with('reserva.huesped')
            ->when($buscar, function ($c) use ($buscar) {
                $c->where(function ($q) use ($buscar) {
                    $q->where('detalle', 'like', "%{$buscar}%")
                        ->orWhereHas('reserva', fn ($r) => $r->where('codigo', 'like', "%{$buscar}%"));
                });
            })
            ->latest()->paginate(10)->withQueryString();

        return view('pagos.indice', compact('pagos', 'buscar'));
    }

    public function crear(Request $peticion)
    {
        $reservas = Reserva::with('huesped')->whereIn('estado', ['confirmada', 'en_curso'])->latest()->get();
        $elegida = $peticion->get('reserva_id');

        return view('pagos.crear', compact('reservas', 'elegida'));
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate([
            'reserva_id' => ['required', 'exists:reservas,id'],
            'forma_pago' => ['required', 'in:efectivo,tarjeta,transferencia'],
            'monto' => ['required', 'numeric', 'min:1'],
            'detalle' => ['nullable', 'string', 'max:200'],
        ]);

        $pago = DB::transaction(function () use ($datos) {
            $reserva = Reserva::whereKey($datos['reserva_id'])->lockForUpdate()->firstOrFail();

            if (! in_array($reserva->estado, ['confirmada', 'en_curso'])) {
                throw ValidationException::withMessages(['reserva_id' => 'Solo se puede cobrar una reserva confirmada o en curso']);
            }

            if ($datos['monto'] > $reserva->saldo()) {
                throw ValidationException::withMessages(['monto' => 'El monto supera el saldo de Bs ' . number_format($reserva->saldo(), 0)]);
            }

            $pago = Pago::create([
                'reserva_id' => $reserva->id,
                'forma_pago' => $datos['forma_pago'],
                'monto' => $datos['monto'],
                'detalle' => $datos['detalle'] ?? null,
                'fecha_pago' => now(),
                'estado' => 'pagado',
            ]);

            Caja::registrar([
                'tipo' => 'ingreso',
                'metodo' => $pago->forma_pago,
                'monto' => $pago->monto,
                'concepto' => 'Pago reserva ' . $reserva->codigo,
                'referencia' => $pago->detalle,
                'pago_id' => $pago->id,
            ]);

            return $pago;
        });

        return redirect()->route('pagos.comprobante', $pago)->with('ok', 'Pago registrado');
    }

    public function comprobante(Pago $pago)
    {
        $pago->load('reserva.huesped', 'reserva.habitacion');

        return view('pagos.comprobante', compact('pago'));
    }

    public function pdf(Pago $pago)
    {
        $pago->load('reserva.huesped', 'reserva.habitacion');

        return Pdf::loadView('pagos.recibo', compact('pago'))->download('comprobante-' . $pago->id . '.pdf');
    }
}
