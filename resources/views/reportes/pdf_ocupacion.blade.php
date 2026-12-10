<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Reporte de ocupación</title>
<style>
body{font-family:DejaVu Sans, sans-serif; color:#1e293b; font-size:12px}
h1{font-size:18px} .sub{color:#64748b; font-size:11px}
table{width:100%; border-collapse:collapse; margin-top:12px}
th,td{padding:6px 8px; border:1px solid #cbd5e1; text-align:left; font-size:11px}
th{background:#f1f5f9}
</style>
</head>
<body>
<h1>Mi Hotel · Demo · Reporte de ocupación</h1>
<p class="sub">{{ date('d/m/Y H:i') }} · {{ $porcentaje }}% ocupado · {{ $total }} habitaciones</p>
<p>Libres: {{ $porEstado['disponible'] ?? 0 }} · Ocupadas: {{ $porEstado['ocupada'] ?? 0 }} · Limpieza: {{ $porEstado['limpieza'] ?? 0 }} · Mantención: {{ $porEstado['mantenimiento'] ?? 0 }}</p>
<table>
<tr><th>Código</th><th>Huésped</th><th>Hab.</th><th>Fechas</th><th>Estado</th></tr>
@foreach ($activas as $reserva)
<tr><td>{{ $reserva->codigo }}</td><td>{{ $reserva->huesped->nombre_completo ?? '' }}</td><td>{{ $reserva->detalles->count() > 1 ? $reserva->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') : ($reserva->habitacion->numero ?? '') }}</td><td>{{ $reserva->fecha_ingreso->format('d/m/Y') }} → {{ $reserva->fecha_salida->format('d/m/Y') }}</td><td>{{ str_replace('_', ' ', $reserva->estado) }}</td></tr>
@endforeach
</table>
</body>
</html>
