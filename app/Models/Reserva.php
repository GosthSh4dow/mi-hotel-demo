<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table = 'reservas';

    protected $fillable = [
        'codigo',
        'huesped_id',
        'habitacion_id',
        'fecha_ingreso',
        'fecha_salida',
        'hora_ingreso',
        'hora_salida',
        'personas',
        'otros',
        'total',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
            'fecha_salida' => 'date',
            'total' => 'decimal:2',
        ];
    }

    public function huesped()
    {
        return $this->belongsTo(Huesped::class, 'huesped_id');
    }

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }

    public function detalles()
    {
        return $this->hasMany(ReservaHabitacion::class, 'reserva_id');
    }

    public function habitaciones()
    {
        return $this->belongsToMany(Habitacion::class, 'reserva_habitacion', 'reserva_id', 'habitacion_id')
            ->withPivot(['personas', 'precio_noche', 'subtotal'])
            ->withTimestamps();
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class, 'reserva_id');
    }

    public function totalPagado(): float
    {
        return (float) $this->pagos()->where('estado', 'pagado')->sum('monto');
    }

    public function saldo(): float
    {
        return (float) $this->total - $this->totalPagado();
    }
}
