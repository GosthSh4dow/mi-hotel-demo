<?php

namespace App\Http\Controllers;

use App\Models\Piso;
use Illuminate\Http\Request;

class PisoController extends Controller
{
    public function indice()
    {
        $pisos = Piso::withCount(['habitaciones as libres' => fn ($c) => $c->where('estado', 'disponible')])
            ->withCount('habitaciones')->orderBy('nombre')->get();

        return view('pisos.indice', compact('pisos'));
    }

    public function crear()
    {
        return view('pisos.crear');
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate([
            'nombre' => ['required', 'string', 'max:30', 'unique:pisos,nombre'],
            'descripcion' => ['nullable', 'string', 'max:150'],
        ]);

        Piso::create($datos);

        return redirect()->route('pisos.indice')->with('ok', 'Piso creado');
    }

    public function editar(Piso $piso)
    {
        return view('pisos.editar', compact('piso'));
    }

    public function actualizar(Request $peticion, Piso $piso)
    {
        $datos = $peticion->validate([
            'nombre' => ['required', 'string', 'max:30', 'unique:pisos,nombre,' . $piso->id],
            'descripcion' => ['nullable', 'string', 'max:150'],
        ]);

        $piso->update($datos);

        return redirect()->route('pisos.indice')->with('ok', 'Piso actualizado');
    }

    public function eliminar(Piso $piso)
    {
        return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }
}
