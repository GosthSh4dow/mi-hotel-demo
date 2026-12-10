<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function indice()
    {
        $usuarios = Usuario::orderBy('nombre')->paginate(10);

        return view('usuarios.indice', compact('usuarios'));
    }

    public function crear()
    {
        return view('usuarios.crear');
    }

    public function guardar(Request $peticion)
    {
        $datos = $peticion->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['nullable', 'string', 'max:100'],
            'correo' => ['required', 'email', 'unique:usuarios,correo'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario'],
            'clave' => ['required', 'string', 'min:6'],
            'rol' => ['required', 'in:administrador,recepcion'],
            'estado' => ['required', 'in:activo,inactivo'],
        ]);

        Usuario::create($datos);

        return redirect()->route('usuarios.indice')->with('ok', 'Usuario creado');
    }

    public function editar(Usuario $usuario)
    {
        return view('usuarios.editar', compact('usuario'));
    }

    public function actualizar(Request $peticion, Usuario $usuario)
    {
        $datos = $peticion->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido' => ['nullable', 'string', 'max:100'],
            'correo' => ['required', 'email', 'unique:usuarios,correo,' . $usuario->id],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario,' . $usuario->id],
            'clave' => ['nullable', 'string', 'min:6'],
            'rol' => ['required', 'in:administrador,recepcion'],
            'estado' => ['required', 'in:activo,inactivo'],
        ]);

        if (empty($datos['clave'])) {
            unset($datos['clave']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.indice')->with('ok', 'Usuario actualizado');
    }

    public function eliminar(Usuario $usuario)
    {
        return back()->with('error', 'Función desactivada en modo demo. Ningún usuario puede eliminar.');
    }
}
