<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head><meta charset="UTF-8"></head>
<body>
<h2>Mi Hotel · Reporte general ({{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }})</h2>

<h3>Resumen</h3>
<table border="1">
<tr><th>Concepto</th><th>Monto (Bs)</th></tr>
<tr><td>Ingresos</td><td>{{ number_format($totalIngresos, 2) }}</td></tr>
<tr><td>Egresos</td><td>{{ number_format($totalEgresos, 2) }}</td></tr>
<tr><td>Balance</td><td>{{ number_format($balance, 2) }}</td></tr>
<tr><td>Cobros de reservas</td><td>{{ number_format($cobrosReserva, 2) }}</td></tr>
<tr><td>Ingresos manuales</td><td>{{ number_format($ingresosManuales, 2) }}</td></tr>
<tr><td>Diferencia en cierres</td><td>{{ number_format($diferencias, 2) }}</td></tr>
<tr><td>Ocupación actual</td><td>{{ $porcentaje }}% ({{ $porEstadoHab['ocupada'] ?? 0 }}/{{ $totalHab }})</td></tr>
</table>

<h3>Por método</h3>
<table border="1">
<tr><th>Método</th><th>Ingresos (Bs)</th><th>Egresos (Bs)</th><th>Neto (Bs)</th></tr>
@foreach ($porMetodo as $fila)
<tr><td>{{ $fila['etiqueta'] }}</td><td>{{ number_format($fila['ingresos'], 2) }}</td><td>{{ number_format($fila['egresos'], 2) }}</td><td>{{ number_format($fila['ingresos'] - $fila['egresos'], 2) }}</td></tr>
@endforeach
</table>

<h3>Movimiento diario</h3>
<table border="1">
<tr><th>Fecha</th><th>Ingresos (Bs)</th><th>Egresos (Bs)</th><th>Neto (Bs)</th></tr>
@foreach ($porDia as $d)
<tr><td>{{ $d['fecha']->format('d/m/Y') }}</td><td>{{ number_format($d['ingresos'], 2) }}</td><td>{{ number_format($d['egresos'], 2) }}</td><td>{{ number_format($d['ingresos'] - $d['egresos'], 2) }}</td></tr>
@endforeach
</table>

<h3>Movimientos ({{ $movimientos->count() }})</h3>
<table border="1">
<tr><th>Fecha</th><th>Concepto</th><th>Tipo</th><th>Método</th><th>Usuario</th><th>Monto (Bs)</th></tr>
@foreach ($movimientos as $m)
<tr><td>{{ $m->created_at->format('d/m/Y H:i') }}</td><td>{{ $m->concepto }}@if($m->pago?->reserva?->codigo) · {{ $m->pago->reserva->codigo }}@endif</td><td>{{ ucfirst($m->tipo) }}</td><td>{{ ucfirst($m->metodo) }}</td><td>{{ $m->usuario?->nombre_completo ?? '' }}</td><td>{{ number_format($m->monto, 2) }}</td></tr>
@endforeach
</table>

<h3>Habitaciones ocupadas ({{ $ocupadas->count() }})</h3>
<table border="1">
<tr><th>Hab.</th><th>Piso</th><th>Huésped</th><th>Reserva</th></tr>
@foreach ($ocupadas as $h)
@php $r = $h->reservas->first(); @endphp
<tr><td>{{ $h->numero }}</td><td>{{ $h->piso?->nombre }}</td><td>{{ $r?->huesped?->nombre_completo ?? '' }}</td><td>{{ $r?->codigo ?? '' }}</td></tr>
@endforeach
</table>

<h3>Habitaciones libres ({{ $libres->count() }})</h3>
<table border="1">
<tr><th>Hab.</th><th>Piso</th><th>Tipo</th><th>Capacidad</th><th>Precio/noche (Bs)</th></tr>
@foreach ($libres as $h)
<tr><td>{{ $h->numero }}</td><td>{{ $h->piso?->nombre }}</td><td>{{ ucfirst($h->tipo) }}</td><td>{{ $h->capacidad }}</td><td>{{ number_format($h->precio, 2) }}</td></tr>
@endforeach
</table>

<h3>Reservas con llegada en el periodo ({{ $reservas->count() }})</h3>
<table border="1">
<tr><th>Código</th><th>Huésped</th><th>Habs.</th><th>Llegada</th><th>Salida</th><th>Estado</th><th>Total (Bs)</th><th>Cobrado (Bs)</th></tr>
@foreach ($reservas as $r)
<tr><td>{{ $r->codigo }}</td><td>{{ $r->huesped->nombre_completo ?? '' }}</td><td>{{ $r->detalles->count() > 1 ? $r->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') : ($r->habitacion->numero ?? '') }}</td><td>{{ $r->fecha_ingreso->format('d/m/Y') }}</td><td>{{ $r->fecha_salida->format('d/m/Y') }}</td><td>{{ str_replace('_', ' ', $r->estado) }}</td><td>{{ number_format($r->total, 2) }}</td><td>{{ number_format($r->totalPagado(), 2) }}</td></tr>
@endforeach
</table>

<h3>Cierres de caja ({{ $cierres->count() }})</h3>
<table border="1">
<tr><th>Cierre</th><th>Abrió</th><th>Cerró</th><th>Sistema (Bs)</th><th>Físico (Bs)</th><th>Diferencia (Bs)</th></tr>
@foreach ($cierres as $c)
<tr><td>{{ $c->cerrada_en?->format('d/m/Y H:i') }}</td><td>{{ $c->usuarioApertura->nombre_completo ?? '' }}</td><td>{{ $c->usuarioCierre->nombre_completo ?? '' }}</td><td>{{ number_format($c->monto_sistema, 2) }}</td><td>{{ number_format($c->monto_cierre, 2) }}</td><td>{{ number_format($c->diferencia, 2) }}</td></tr>
@endforeach
</table>
</body>
</html>
