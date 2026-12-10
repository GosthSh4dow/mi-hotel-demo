<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Reporte de ingresos</title>
<style>
body{font-family:DejaVu Sans, sans-serif; color:#1e293b; font-size:12px}
h1{font-size:18px} .sub{color:#64748b; font-size:11px}
table{width:100%; border-collapse:collapse; margin-top:12px}
th,td{padding:6px 8px; border:1px solid #cbd5e1; text-align:left; font-size:11px}
th{background:#f1f5f9} .der{text-align:right}
.total{font-size:15px; font-weight:bold; color:#064E3B}
</style>
</head>
<body>
<h1>Mi Hotel · Demo · Reporte de ingresos</h1>
<p class="sub">Periodo {{ $desde }} → {{ $hasta }}</p>
<table>
<tr><th>Fecha</th><th>Reserva</th><th>Huésped</th><th>Forma</th><th class="der">Monto</th></tr>
@foreach ($pagos as $pago)
<tr><td>{{ $pago->fecha_pago?->format('d/m/Y') }}</td><td>{{ $pago->reserva->codigo ?? '' }}</td><td>{{ $pago->reserva->huesped->nombre_completo ?? '' }}</td><td style="text-transform:capitalize">{{ $pago->forma_pago }}</td><td class="der">Bs {{ number_format($pago->monto, 0) }}</td></tr>
@endforeach
<tr><td colspan="4"><strong>Total</strong></td><td class="der total">Bs {{ number_format($total, 0) }}</td></tr>
</table>
</body>
</html>
