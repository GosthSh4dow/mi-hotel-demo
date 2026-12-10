<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaHabitacion extends Model
{
    protected $table = 'reserva_habitacion';

    protected $fillable = [
        'reserva_id',
        'habitacion_id',
        'personas',
        'precio_noche',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'precio_noche' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function reserva()
    {
        return $this->belongsTo(Reserva::class, 'reserva_id');
    }

    public function habitacion()
    {
        return $this->belongsTo(Habitacion::class, 'habitacion_id');
    }
}
