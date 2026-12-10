<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Comprobante {{ $pago->id }}</title>
<style>
body{font-family:DejaVu Sans, sans-serif; color:#1e293b; font-size:12px}
.caja{border:1px solid #cbd5e1; border-radius:8px; padding:20px; max-width:520px; margin:0 auto}
.titulo{font-size:18px; font-weight:bold}
.sub{color:#64748b; font-size:11px}
table{width:100%; border-collapse:collapse; margin-top:12px}
td{padding:6px 0; border-bottom:1px solid #e2e8f0}
.der{text-align:right}
.total{font-size:16px; font-weight:bold; color:#064E3B}
</style>
</head>
<body>
<div class="caja">
<p class="titulo">Mi Hotel · Demo</p>
<p class="sub">Comprobante de pago · Pago #{{ $pago->id }} · {{ $pago->fecha_pago?->format('d/m/Y H:i') }}</p>
<table>
<tr><td>Reserva</td><td class="der">{{ $pago->reserva->codigo ?? '' }}</td></tr>
<tr><td>Huésped</td><td class="der">{{ $pago->reserva->huesped->nombre_completo ?? '' }}</td></tr>
<tr><td>Documento</td><td class="der">{{ $pago->reserva->huesped->documento ?? '' }}</td></tr>
<tr><td>Habitación</td><td class="der">Hab. {{ $pago->reserva->habitacion->numero ?? '' }}</td></tr>
<tr><td>Estancia</td><td class="der">{{ $pago->reserva->fecha_ingreso->format('d/m/Y') }} → {{ $pago->reserva->fecha_salida->format('d/m/Y') }}</td></tr>
<tr><td>Forma de pago</td><td class="der" style="text-transform:capitalize">{{ $pago->forma_pago }}</td></tr>
<tr><td>Monto pagado</td><td class="der total">Bs {{ number_format($pago->monto, 0) }}</td></tr>
<tr><td>Total reserva</td><td class="der">Bs {{ number_format($pago->reserva->total, 0) }}</td></tr>
<tr><td>Saldo restante</td><td class="der">Bs {{ number_format($pago->reserva->saldo(), 0) }}</td></tr>
</table>
</div>
</body>
</html>
