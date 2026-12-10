<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Reporte general</title>
<style>
body{font-family:DejaVu Sans, sans-serif; color:#1e293b; font-size:11px}
h1{font-size:17px; margin:0 0 2px} h2{font-size:12px; margin:14px 0 6px}
.sub{color:#64748b; font-size:10px}
table{width:100%; border-collapse:collapse; margin-top:6px}
th,td{padding:5px 6px; border:1px solid #cbd5e1; text-align:left; font-size:10px}
th{background:#f1f5f9} .der{text-align:right}
.caja{border:1px solid #cbd5e1; padding:8px; width:23%; display:inline-block; vertical-align:top; margin-right:1%}
.caja p{margin:2px 0} .valor{font-size:13px; font-weight:bold; color:#064E3B}
.verde{color:#00A86B} .rojo{color:#B91C1C} .total{font-weight:bold; color:#064E3B}
</style>
</head>
<body>
<h1>Mi Hotel · Demo · Reporte general</h1>
<p class="sub">Del {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · generado {{ now()->format('d/m/Y H:i') }}</p>

<div style="margin-top:10px">
<div class="caja"><p class="sub">Ingresos</p><p class="valor">Bs {{ number_format($totalIngresos, 2) }}</p></div>
<div class="caja"><p class="sub">Egresos</p><p class="valor">Bs {{ number_format($totalEgresos, 2) }}</p></div>
<div class="caja"><p class="sub">Balance</p><p class="valor">Bs {{ number_format($balance, 2) }}</p></div>
<div class="caja"><p class="sub">Ocupación actual</p><p class="valor">{{ $porcentaje }}% ({{ $porEstadoHab['ocupada'] ?? 0 }}/{{ $totalHab }})</p></div>
</div>

<h2>Contabilidad por método</h2>
<table>
<tr><th>Método</th><th class="der">Ingresos</th><th class="der">Egresos</th><th class="der">Neto</th></tr>
@foreach ($porMetodo as $fila)
<tr><td>{{ $fila['etiqueta'] }}</td><td class="der">Bs {{ number_format($fila['ingresos'], 2) }}</td><td class="der">Bs {{ number_format($fila['egresos'], 2) }}</td><td class="der">Bs {{ number_format($fila['ingresos'] - $fila['egresos'], 2) }}</td></tr>
@endforeach
<tr><td><strong>Totales</strong></td><td class="der total">Bs {{ number_format($totalIngresos, 2) }}</td><td class="der total">Bs {{ number_format($totalEgresos, 2) }}</td><td class="der total">Bs {{ number_format($balance, 2) }}</td></tr>
<tr><td><strong>Origen de ingresos</strong></td><td colspan="3">Cobros de reservas Bs {{ number_format($cobrosReserva, 2) }} · Manuales Bs {{ number_format($ingresosManuales, 2) }} · Cierres con diferencia Bs {{ number_format($diferencias, 2) }}</td></tr>
</table>

<h2>Movimiento diario</h2>
<table>
<tr><th>Fecha</th><th class="der">Ingresos</th><th class="der">Egresos</th><th class="der">Neto</th></tr>
@foreach ($porDia as $d)
<tr><td>{{ $d['fecha']->format('d/m/Y') }}</td><td class="der">Bs {{ number_format($d['ingresos'], 2) }}</td><td class="der">Bs {{ number_format($d['egresos'], 2) }}</td><td class="der">Bs {{ number_format($d['ingresos'] - $d['egresos'], 2) }}</td></tr>
@endforeach
</table>

<h2>Habitaciones ocupadas ({{ $ocupadas->count() }})</h2>
<table>
<tr><th>Hab.</th><th>Piso</th><th>Huésped</th><th>Reserva</th></tr>
@forelse ($ocupadas as $h)
@php $r = $h->reservas->first(); @endphp
<tr><td>{{ $h->numero }}</td><td>{{ $h->piso?->nombre }}</td><td>{{ $r?->huesped?->nombre_completo ?? '—' }}</td><td>{{ $r?->codigo ?? '—' }}</td></tr>
@empty
<tr><td colspan="4">Ninguna ocupada.</td></tr>
@endforelse
</table>

<h2>Habitaciones libres ({{ $libres->count() }})</h2>
<table>
<tr><th>Hab.</th><th>Piso</th><th>Tipo</th><th class="der">Precio/noche</th></tr>
@forelse ($libres as $h)
<tr><td>{{ $h->numero }}</td><td>{{ $h->piso?->nombre }}</td><td>{{ ucfirst($h->tipo) }} · hasta {{ $h->capacidad }}</td><td class="der">Bs {{ number_format($h->precio, 2) }}</td></tr>
@empty
<tr><td colspan="4">Sin habitaciones libres.</td></tr>
@endforelse
</table>

<h2>Movimientos ({{ $movimientos->count() }})</h2>
<table>
<tr><th>Fecha</th><th>Concepto</th><th>Tipo</th><th>Método</th><th>Usuario</th><th class="der">Monto</th></tr>
@forelse ($movimientos as $m)
<tr><td>{{ $m->created_at->format('d/m H:i') }}</td><td>{{ $m->concepto }}@if($m->pago?->reserva?->codigo) · {{ $m->pago->reserva->codigo }}@endif</td><td>{{ ucfirst($m->tipo) }}</td><td>{{ ucfirst($m->metodo) }}</td><td>{{ $m->usuario?->nombre_completo ?? '—' }}</td><td class="der {{ $m->tipo === 'ingreso' ? 'verde' : 'rojo' }}">{{ $m->tipo === 'ingreso' ? '+' : '−' }} Bs {{ number_format($m->monto, 2) }}</td></tr>
@empty
<tr><td colspan="6">Sin movimientos en este periodo.</td></tr>
@endforelse
<tr><td colspan="5"><strong>Balance</strong></td><td class="der total">Bs {{ number_format($balance, 2) }}</td></tr>
</table>

<h2>Reservas con llegada en el periodo ({{ $reservas->count() }})</h2>
<table>
<tr><th>Código</th><th>Huésped</th><th>Habs.</th><th>Fechas</th><th>Estado</th><th class="der">Total</th><th class="der">Cobrado</th></tr>
@forelse ($reservas as $r)
<tr><td>{{ $r->codigo }}</td><td>{{ $r->huesped->nombre_completo ?? '' }}</td><td>{{ $r->detalles->count() > 1 ? $r->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') : ($r->habitacion->numero ?? '') }}</td><td>{{ $r->fecha_ingreso->format('d/m/Y') }} → {{ $r->fecha_salida->format('d/m/Y') }}</td><td>{{ str_replace('_', ' ', $r->estado) }}</td><td class="der">Bs {{ number_format($r->total, 2) }}</td><td class="der">Bs {{ number_format($r->totalPagado(), 2) }}</td></tr>
@empty
<tr><td colspan="7">Sin llegadas en este periodo.</td></tr>
@endforelse
<tr><td colspan="5"><strong>Totales</strong></td><td class="der total">Bs {{ number_format($reservasTotal, 2) }}</td><td class="der total">Bs {{ number_format($reservasCobrado, 2) }}</td></tr>
</table>
</body>
</html>
