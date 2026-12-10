<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Reporte mensual de caja</title>
<style>
body{font-family:DejaVu Sans, sans-serif; color:#1e293b; font-size:11px}
h1{font-size:17px; margin:0 0 2px} h2{font-size:12px; margin:14px 0 6px}
.sub{color:#64748b; font-size:10px}
table{width:100%; border-collapse:collapse; margin-top:6px}
th,td{padding:5px 6px; border:1px solid #cbd5e1; text-align:left; font-size:10px}
th{background:#f1f5f9} .der{text-align:right}
.caja{border:1px solid #cbd5e1; padding:8px; width:24%; display:inline-block; vertical-align:top; margin-right:1%}
.caja p{margin:2px 0} .valor{font-size:13px; font-weight:bold; color:#064E3B}
.verde{color:#00A86B} .rojo{color:#B91C1C} .total{font-weight:bold; color:#064E3B}
</style>
</head>
<body>
<h1>Mi Hotel · Demo · Reporte mensual de caja</h1>
<p class="sub">{{ $etiquetaMes }} · generado {{ now()->format('d/m/Y H:i') }}</p>

<div style="margin-top:10px">
<div class="caja"><p class="sub">Ingresos</p><p class="valor">Bs {{ number_format($totalIngresos, 2) }}</p></div>
<div class="caja"><p class="sub">Egresos</p><p class="valor">Bs {{ number_format($totalEgresos, 2) }}</p></div>
<div class="caja"><p class="sub">Balance</p><p class="valor">Bs {{ number_format($balance, 2) }}</p></div>
<div class="caja"><p class="sub">Diferencia en cierres</p><p class="valor">{{ $diferencias > 0 ? '+' : '' }}Bs {{ number_format($diferencias, 2) }}</p></div>
</div>

<h2>Resumen por método</h2>
<table>
<tr><th>Método</th><th class="der">Ingresos</th><th class="der">Egresos</th><th class="der">Neto</th></tr>
@foreach ($porMetodo as $metodo)
<tr><td>{{ $metodo['etiqueta'] }}</td><td class="der">Bs {{ number_format($metodo['ingresos'], 2) }}</td><td class="der">Bs {{ number_format($metodo['egresos'], 2) }}</td><td class="der">Bs {{ number_format($metodo['ingresos'] - $metodo['egresos'], 2) }}</td></tr>
@endforeach
<tr><td><strong>Origen de ingresos</strong></td><td colspan="3">Cobros de reservas Bs {{ number_format($cobrosReserva, 2) }} · Manuales Bs {{ number_format($ingresosManuales, 2) }}</td></tr>
</table>

<h2>Cierres del mes</h2>
@if ($cierres->count())
<table>
<tr><th>Caja</th><th>Abrió</th><th>Cerró</th><th>Fecha y hora</th><th class="der">Sistema</th><th class="der">Contado</th><th class="der">Diferencia</th></tr>
@foreach ($cierres as $cierre)
<tr>
<td>#{{ $cierre->id }}</td>
<td>{{ $cierre->usuarioApertura?->nombre_completo }}</td>
<td>{{ $cierre->usuarioCierre?->nombre_completo ?? '—' }}</td>
<td>{{ $cierre->cerrada_en?->format('d/m/Y H:i') }}</td>
<td class="der">Bs {{ number_format($cierre->monto_sistema, 2) }}</td>
<td class="der">Bs {{ number_format($cierre->monto_cierre, 2) }}</td>
<td class="der {{ (float) $cierre->diferencia === 0.0 ? 'verde' : 'rojo' }}">{{ (float) $cierre->diferencia > 0 ? '+' : '' }}{{ number_format($cierre->diferencia, 2) }}</td>
</tr>
@endforeach
<tr><td colspan="6"><strong>Total diferencia</strong></td><td class="der total">{{ $diferencias > 0 ? '+' : '' }}Bs {{ number_format($diferencias, 2) }}</td></tr>
</table>
@else
<p class="sub">Sin cierres registrados en este mes.</p>
@endif

<h2>Movimientos del mes</h2>
@if ($movimientos->count())
<table>
<tr><th>Fecha</th><th>Caja</th><th>Tipo</th><th>Concepto</th><th>Método</th><th>Usuario</th><th class="der">Monto</th></tr>
@foreach ($movimientos as $movimiento)
<tr>
<td>{{ $movimiento->created_at->format('d/m H:i') }}</td>
<td>#{{ $movimiento->caja_id }}</td>
<td>{{ ucfirst($movimiento->tipo) }}</td>
<td>{{ $movimiento->concepto }}@if ($movimiento->referencia) · {{ $movimiento->referencia }}@endif</td>
<td>{{ ucfirst($movimiento->metodo) }}</td>
<td>{{ $movimiento->usuario?->nombre_completo ?? '—' }}</td>
<td class="der {{ $movimiento->tipo === 'ingreso' ? 'verde' : 'rojo' }}">{{ $movimiento->tipo === 'ingreso' ? '+' : '−' }} Bs {{ number_format($movimiento->monto, 2) }}</td>
</tr>
@endforeach
<tr><td colspan="6"><strong>Balance del mes</strong></td><td class="der total">Bs {{ number_format($balance, 2) }}</td></tr>
</table>
@else
<p class="sub">Sin movimientos registrados en este mes.</p>
@endif
</body>
</html>
