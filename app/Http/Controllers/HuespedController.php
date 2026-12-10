<?php

namespace App\Http\Controllers;

use App\Models\Huesped;
use Illuminate\Http\Request;

class HuespedController extends Controller
{
    public function indice(Request $peticion)
    {
        $buscar = $peticion->get('buscar');
        $huespedes = Huesped::when($buscar, function ($consulta) use ($buscar) {
            $consulta->where(function ($q) use ($buscar) {
                $q->where('nombres', 'like', "%{$buscar}%")
                    ->orWhere('apellido_paterno', 'like', "%{$buscar}%")
                    ->orWhere('apellido_materno', 'like', "%{$buscar}%")
                    ->orWhere('documento', 'like', "%{$buscar}%");
            });
        })->orderBy('nombres')->paginate(10)->withQueryString();

        return view('huespedes.indice', compact('huespedes', 'buscar'));
    }

    public function buscar(Request $peticion)
    {
        if ($peticion->filled('q')) {
            $texto = trim($peticion->get('q'));

            $resultados = Huesped::where(function ($q) use ($texto) {
                $q->where('documento', 'like', "%{$texto}%")
                    ->orWhere('nombres', 'like', "%{$texto}%")
                    ->orWhere('apellido_paterno', 'like', "%{$texto}%")
                    ->orWhere('apellido_materno', 'like', "%{$texto}%");
            })->orderByRaw('CASE WHEN documento = ? THEN 0 WHEN documento LIKE ? THEN 1 ELSE 2 END', [$texto, $texto . '%'])->orderBy('nombres')->take(8)->get();

            $resultados = $resultados->map(fn ($h) => [
                'id' => $h->id,
                'documento' => $h->documento,
                'nombres' => $h->nombres,
                'apellido_paterno' => $h->apellido_paterno,
                'apellido_materno' => $h->apellido_materno,
                'celular' => $h->celular,
                'tipo' => $h->tipo,
                'nivel_fidelidad' => $h->nivel_fidelidad,
                'fidelidad_badge' => $h->fidelidad_badge,
                'estadias' => $h->estadias,
                'total_gastado' => $h->total_gastado,
                'ultima_visita' => $h->ultima_visita,
            ]);

            return response()->json(['resultados' => $resultados]);
        }

        $huesped = Huesped::where('documento', $peticion->get('documento', ''))->first();

        if (! $huesped) {
            return response()->json(['existe' => false]);
        }

        return response()->json(['existe' => true, 'huesped' => [
            'nombres' => $huesped->nombres,
            'apellido_paterno' => $huesped->apellido_paterno,
            'apellido_materno' => $huesped->apellido_materno,
            'celular' => $huesped->celular,
            'tipo' => $huesped->tipo,
        ]]);
    }

    public function crear()
    {
        return view('huespedes.crear');
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['nullable', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'documento' => ['required', 'string', 'max:30', 'unique:huespedes,documento'],
            'celular' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:150'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'tipo' => ['required', 'in:nuevo,frecuente,empresa'],
            'preferencias' => ['nullable', 'string'],
        ]);

        Huesped::create($datos);

        return redirect()->route('huespedes.indice')->with('ok', 'Huésped registrado');
    }

    public function editar(Huesped $huesped)
    {
        return view('huespedes.editar', ['huesped' => $huesped]);
    }

    public function actualizar(Request $peticion, Huesped $huesped)
    {
        $datos = $peticion->validate([
            'nombres' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['nullable', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'documento' => ['required', 'string', 'max:30', 'unique:huespedes,documento,' . $huesped->id],
            'celular' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:150'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'nacionalidad' => ['nullable', 'string', 'max:60'],
            'tipo' => ['required', 'in:nuevo,frecuente,empresa'],
            'preferencias' => ['nullable', 'string'],
        ]);

        $huesped->update($datos);

        return redirect()->route('huespedes.indice')->with('ok', 'Huésped actualizado');
    }

    public function eliminar(Huesped $huesped)
    {
        return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }
}
