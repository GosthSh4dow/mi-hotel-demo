<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $table = 'cajas';

    protected $fillable = [
        'usuario_apertura_id',
        'usuario_cierre_id',
        'monto_apertura',
        'monto_sistema',
        'monto_cierre',
        'diferencia',
        'estado',
        'abierta_en',
        'cerrada_en',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'monto_apertura' => 'decimal:2',
            'monto_sistema' => 'decimal:2',
            'monto_cierre' => 'decimal:2',
            'diferencia' => 'decimal:2',
            'abierta_en' => 'datetime',
            'cerrada_en' => 'datetime',
        ];
    }

    public function usuarioApertura()
    {
        return $this->belongsTo(Usuario::class, 'usuario_apertura_id');
    }

    public function usuarioCierre()
    {
        return $this->belongsTo(Usuario::class, 'usuario_cierre_id');
    }

    public function movimientos()
    {
        return $this->hasMany(MovimientoCaja::class, 'caja_id');
    }

    public function totalIngresos(): float
    {
        return (float) $this->movimientos->where('tipo', 'ingreso')->sum('monto');
    }

    public function totalEgresos(): float
    {
        return (float) $this->movimientos->where('tipo', 'egreso')->sum('monto');
    }

    public function ingresosEfectivo(): float
    {
        return (float) $this->movimientos->where('tipo', 'ingreso')->where('metodo', 'efectivo')->sum('monto');
    }

    public function egresosEfectivo(): float
    {
        return (float) $this->movimientos->where('tipo', 'egreso')->where('metodo', 'efectivo')->sum('monto');
    }

    public function esperadoEfectivo(): float
    {
        return (float) $this->monto_apertura + $this->ingresosEfectivo() - $this->egresosEfectivo();
    }

    public function saldo(): float
    {
        return (float) $this->monto_apertura + $this->totalIngresos() - $this->totalEgresos();
    }

    public static function abierta(): ?self
    {
        return static::where('estado', 'abierta')->latest('abierta_en')->first();
    }

    public static function registrar(array $datos): ?MovimientoCaja
    {
        $caja = static::abierta();

        if (! $caja) {
            return null;
        }

        return $caja->movimientos()->create([
            'usuario_id' => auth()->id(),
            'tipo' => $datos['tipo'] ?? 'ingreso',
            'metodo' => $datos['metodo'] ?? 'efectivo',
            'monto' => $datos['monto'],
            'concepto' => $datos['concepto'],
            'referencia' => $datos['referencia'] ?? null,
            'pago_id' => $datos['pago_id'] ?? null,
        ]);
    }
}
