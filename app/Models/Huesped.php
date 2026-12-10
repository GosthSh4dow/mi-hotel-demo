<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Huesped extends Model
{
    protected $table = 'huespedes';

    protected $fillable = [
        'nombres',
        'apellido_paterno',
        'apellido_materno',
        'documento',
        'celular',
        'correo',
        'fecha_nacimiento',
        'nacionalidad',
        'tipo',
        'preferencias',
    ];

    protected function casts(): array
    {
        return ['fecha_nacimiento' => 'date'];
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class, 'huesped_id');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres . ' ' . $this->apellido_paterno . ' ' . $this->apellido_materno);
    }

    public function getEstadiasAttribute(): int
    {
        return (int) $this->reservas()->where('estado', 'finalizada')->count();
    }

    public function getTotalGastadoAttribute(): float
    {
        return (float) \App\Models\Pago::whereHas('reserva', fn ($q) => $q->where('huesped_id', $this->id))->where('estado', 'pagado')->sum('monto');
    }

    public function getUltimaVisitaAttribute(): ?string
    {
        $fecha = $this->reservas()->where('estado', 'finalizada')->max('fecha_salida');

        return $fecha ? \Carbon\Carbon::parse($fecha)->format('d/m/Y') : null;
    }

    public function getNivelFidelidadAttribute(): string
    {
        $estadias = $this->estadias;

        if ($estadias >= 5) {
            return 'vip';
        }

        if ($estadias >= 2) {
            return 'frecuente';
        }

        return 'nuevo';
    }

    public function getFidelidadBadgeAttribute(): string
    {
        return match ($this->nivel_fidelidad) {
            'vip' => 'bg-amber-100 text-amber-800 border-amber-200',
            'frecuente' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            default => 'bg-slate-100 text-slate-600 border-slate-200',
        };
    }
}
