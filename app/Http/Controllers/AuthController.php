<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function mostrarEntrar()
    {
        if (Auth::check()) {
            return redirect()->route('tablero');
        }

        return view('auth.entrar');
    }

    public function entrar(Request $peticion)
    {
        $datos = $peticion->validate([
            'usuario' => ['required', 'string'],
            'clave' => ['required', 'string'],
        ], ['required' => 'Completa este campo']);

        $ok = Auth::attempt(
            ['usuario' => $datos['usuario'], 'password' => $datos['clave']],
            $peticion->boolean('recordar')
        );

        if (! $ok) {
            return back()->withErrors(['usuario' => 'Usuario o clave incorrectos'])->onlyInput('usuario');
        }

        if (Auth::user()->estado !== 'activo') {
            Auth::logout();

            return back()->withErrors(['usuario' => 'Tu cuenta está inactiva']);
        }

        $peticion->session()->regenerate();

        return redirect()->intended(route('tablero'));
    }

    public function salir(Request $peticion)
    {
        Auth::logout();
        $peticion->session()->invalidate();
        $peticion->session()->regenerateToken();

        return redirect()->route('entrar');
    }
}
