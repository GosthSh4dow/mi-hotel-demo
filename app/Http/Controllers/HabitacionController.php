<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Piso;
use Illuminate\Http\Request;

class HabitacionController extends Controller
{
    public function indice(Request $peticion)
    {
        $pisoId = $peticion->get('piso');
        $habitaciones = Habitacion::with(['reservas' => fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])->with('huesped'), 'reservaDetalles' => fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))->with('reserva.huesped'), 'piso'])
            ->when($pisoId, fn ($c) => $c->where('piso_id', $pisoId))
            ->orderBy('numero')->get()->groupBy(fn ($h) => $h->piso?->nombre ?? 'Sin piso');
        $pisos = Piso::orderBy('nombre')->get();
        $libres = Habitacion::where('estado', 'disponible')
            ->whereDoesntHave('reservas', fn ($c) => $c->whereIn('estado', ['pendiente', 'confirmada', 'en_curso']))
            ->whereDoesntHave('reservaDetalles', fn ($c) => $c->whereHas('reserva', fn ($r) => $r->whereIn('estado', ['pendiente', 'confirmada', 'en_curso'])))
            ->count();

        return view('habitaciones.indice', compact('habitaciones', 'pisos', 'pisoId', 'libres'));
    }

    public function crear()
    {
        $pisos = Piso::orderBy('nombre')->get();

        return view('habitaciones.crear', compact('pisos'));
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate([
            'numero' => ['required', 'string', 'max:10', 'unique:habitaciones,numero'],
            'piso_id' => ['required', 'exists:pisos,id'],
            'tipo' => ['required', 'in:individual,doble,triple,suite'],
            'precio' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:disponible,ocupada,limpieza,mantenimiento'],
            'bano' => ['required', 'in:privado,compartido'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'tv' => ['nullable', 'boolean'],
            'wifi' => ['nullable', 'boolean'],
            'aire' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);
        $datos['tv'] = $peticion->boolean('tv');
        $datos['wifi'] = $peticion->boolean('wifi');
        $datos['aire'] = $peticion->boolean('aire');

        Habitacion::create($datos);

        return redirect()->route('habitaciones.indice')->with('ok', 'Habitación creada');
    }

    public function editar(Habitacion $habitacion)
    {
        $pisos = Piso::orderBy('nombre')->get();

        return view('habitaciones.editar', compact('habitacion', 'pisos'));
    }

    public function actualizar(Request $peticion, Habitacion $habitacion)
    {
        $datos = $peticion->validate([
            'numero' => ['required', 'string', 'max:10', 'unique:habitaciones,numero,' . $habitacion->id],
            'piso_id' => ['required', 'exists:pisos,id'],
            'tipo' => ['required', 'in:individual,doble,triple,suite'],
            'precio' => ['required', 'numeric', 'min:0'],
            'estado' => ['required', 'in:disponible,ocupada,limpieza,mantenimiento'],
            'bano' => ['required', 'in:privado,compartido'],
            'capacidad' => ['required', 'integer', 'min:1'],
            'tv' => ['nullable', 'boolean'],
            'wifi' => ['nullable', 'boolean'],
            'aire' => ['nullable', 'boolean'],
            'observaciones' => ['nullable', 'string'],
        ]);
        $datos['tv'] = $peticion->boolean('tv');
        $datos['wifi'] = $peticion->boolean('wifi');
        $datos['aire'] = $peticion->boolean('aire');

        $habitacion->update($datos);

        return redirect()->route('habitaciones.indice')->with('ok', 'Habitación actualizada');
    }

    public function eliminar(Habitacion $habitacion)
    {
        return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }
}
