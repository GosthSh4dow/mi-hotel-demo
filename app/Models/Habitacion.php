<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitacion extends Model
{
    protected $table = 'habitaciones';

    protected $fillable = [
        'numero',
        'piso_id',
        'tipo',
        'precio',
        'estado',
        'bano',
        'capacidad',
        'tv',
        'wifi',
        'aire',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'capacidad' => 'integer',
            'piso_id' => 'integer',
            'tv' => 'boolean',
            'wifi' => 'boolean',
            'aire' => 'boolean',
        ];
    }

    public function piso()
    {
        return $this->belongsTo(Piso::class, 'piso_id');
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'habitacion_id');
    }

    public function reservaDetalles()
    {
        return $this->hasMany(ReservaHabitacion::class, 'habitacion_id');
    }

    public function scopeDisponibles($consulta)
    {
        return $consulta->where('estado', 'disponible');
    }

    public function esSuite(): bool
    {
        return $this->tipo === 'suite';
    }

    public function estadoColor(): string
    {
        return match ($this->estado) {
            'disponible' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
            'ocupada' => 'bg-slate-800 text-white border-slate-800',
            'limpieza' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-red-50 text-red-600 border-red-200',
        };
    }
}
