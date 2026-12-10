<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head><meta charset="UTF-8"></head>
<body>
<h2>Mi Hotel · Reporte mensual de caja ({{ $etiquetaMes }})</h2>

<h3>Resumen</h3>
<table border="1">
<tr><th>Concepto</th><th>Monto (Bs)</th></tr>
<tr><td>Ingresos</td><td>{{ number_format($totalIngresos, 2) }}</td></tr>
<tr><td>Egresos</td><td>{{ number_format($totalEgresos, 2) }}</td></tr>
<tr><td>Balance</td><td>{{ number_format($balance, 2) }}</td></tr>
<tr><td>Cobros de reservas</td><td>{{ number_format($cobrosReserva, 2) }}</td></tr>
<tr><td>Ingresos manuales</td><td>{{ number_format($ingresosManuales, 2) }}</td></tr>
<tr><td>Diferencia en cierres (sobr. {{ number_format($sobrantes, 2) }} / falt. {{ number_format($faltantes, 2) }})</td><td>{{ number_format($diferencias, 2) }}</td></tr>
</table>

<h3>Por método</h3>
<table border="1">
<tr><th>Método</th><th>Ingresos (Bs)</th><th>Egresos (Bs)</th><th>Neto (Bs)</th></tr>
@foreach ($porMetodo as $metodo)
<tr><td>{{ $metodo['etiqueta'] }}</td><td>{{ number_format($metodo['ingresos'], 2) }}</td><td>{{ number_format($metodo['egresos'], 2) }}</td><td>{{ number_format($metodo['ingresos'] - $metodo['egresos'], 2) }}</td></tr>
@endforeach
</table>

<h3>Movimiento diario</h3>
<table border="1">
<tr><th>Día</th><th>Ingresos (Bs)</th><th>Egresos (Bs)</th></tr>
@foreach ($porDia as $dia)
<tr><td>{{ $dia['dia'] }}/{{ $inicio->format('m/Y') }}</td><td>{{ number_format($dia['ingresos'], 2) }}</td><td>{{ number_format($dia['egresos'], 2) }}</td></tr>
@endforeach
</table>

<h3>Cierres del mes ({{ $cierres->count() }})</h3>
<table border="1">
<tr><th>Caja</th><th>Abrió</th><th>Cerró</th><th>Fecha</th><th>Sistema (Bs)</th><th>Contado (Bs)</th><th>Diferencia (Bs)</th></tr>
@foreach ($cierres as $cierre)
<tr><td>#{{ $cierre->id }}</td><td>{{ $cierre->usuarioApertura?->nombre_completo }}</td><td>{{ $cierre->usuarioCierre?->nombre_completo ?? '' }}</td><td>{{ $cierre->cerrada_en?->format('d/m/Y H:i') }}</td><td>{{ number_format($cierre->monto_sistema, 2) }}</td><td>{{ number_format($cierre->monto_cierre, 2) }}</td><td>{{ number_format($cierre->diferencia, 2) }}</td></tr>
@endforeach
</table>

<h3>Movimientos del mes ({{ $movimientos->count() }})</h3>
<table border="1">
<tr><th>Fecha</th><th>Caja</th><th>Tipo</th><th>Concepto</th><th>Método</th><th>Usuario</th><th>Monto (Bs)</th></tr>
@foreach ($movimientos as $movimiento)
<tr><td>{{ $movimiento->created_at->format('d/m H:i') }}</td><td>#{{ $movimiento->caja_id }}</td><td>{{ ucfirst($movimiento->tipo) }}</td><td>{{ $movimiento->concepto }}@if ($movimiento->referencia) · {{ $movimiento->referencia }}@endif</td><td>{{ ucfirst($movimiento->metodo) }}</td><td>{{ $movimiento->usuario?->nombre_completo ?? '' }}</td><td>{{ number_format($movimiento->monto, 2) }}</td></tr>
@endforeach
</table>
</body>
</html>
