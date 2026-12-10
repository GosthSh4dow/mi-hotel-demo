<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Autenticable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Autenticable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = [
        'nombre',
        'apellido',
        'correo',
        'usuario',
        'clave',
        'rol',
        'estado',
    ];

    protected $hidden = ['clave', 'remember_token'];

    protected function casts(): array
    {
        return ['clave' => 'hashed'];
    }

    public function getAuthPassword()
    {
        return $this->clave;
    }

    public function esAdmin(): bool
    {
        return $this->rol === 'administrador';
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombre . ' ' . $this->apellido);
    }
}
