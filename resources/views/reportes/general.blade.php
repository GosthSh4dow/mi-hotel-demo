@extends('layouts.app')
@section('titulo', 'Reportes · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Reportes y contabilidad</h1><p class="text-sm text-slate-500">Del {{ $desde->format('d/m/Y') }} al {{ $hasta->format('d/m/Y') }} · Balance: Bs {{ number_format($balance, 0) }}</p></div>
<div class="flex gap-2">
<a href="{{ route('reportes.general.pdf', ['desde' => $desde->toDateString(), 'hasta' => $hasta->toDateString()]) }}" class="bg-white border border-slate-200 text-slate-700 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl hover:border-emerald-300">PDF</a>
<a href="{{ route('reportes.general.excel', ['desde' => $desde->toDateString(), 'hasta' => $hasta->toDateString()]) }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl">Excel</a>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-4">
<form method="GET" action="{{ route('reportes.general') }}" class="flex flex-wrap items-end gap-3 text-[13px]">
<label class="block"><span class="text-slate-600">Desde</span><input name="desde" type="date" value="{{ $desde->toDateString() }}" max="{{ today()->toDateString() }}" class="mt-1 border border-slate-200 rounded-lg px-3 py-2"></label>
<label class="block"><span class="text-slate-600">Hasta</span><input name="hasta" type="date" value="{{ $hasta->toDateString() }}" max="{{ today()->toDateString() }}" class="mt-1 border border-slate-200 rounded-lg px-3 py-2"></label>
<button class="bg-slate-900 text-white px-4 py-2 min-h-[44px] rounded-lg hover:bg-slate-700">Filtrar</button>
<a href="{{ route('reportes.general') }}" class="px-4 py-2 min-h-[44px] rounded-lg border border-slate-200 hover:bg-slate-50 inline-flex items-center">Este mes</a>
</form>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-4">
<div class="flex flex-wrap items-center gap-2 text-[13px]">
<span class="text-slate-500 mr-1">Atajos:</span>
<a href="{{ route('reportes.general', ['desde' => today()->toDateString(), 'hasta' => today()->toDateString()]) }}" class="px-3 py-1.5 min-h-[36px] inline-flex items-center rounded-full border {{ $desde->isToday() && $hasta->isToday() ? 'border-emerald-500 bg-emerald-50 text-emerald-800 font-medium' : 'border-slate-200 hover:border-emerald-300' }}">Hoy</a>
<a href="{{ route('reportes.general', ['desde' => today()->subDays(6)->toDateString(), 'hasta' => today()->toDateString()]) }}" class="px-3 py-1.5 min-h-[36px] inline-flex items-center rounded-full border border-slate-200 hover:border-emerald-300">Últimos 7 días</a>
<a href="{{ route('reportes.general', ['desde' => today()->startOfMonth()->toDateString(), 'hasta' => today()->toDateString()]) }}" class="px-3 py-1.5 min-h-[36px] inline-flex items-center rounded-full border border-slate-200 hover:border-emerald-300">Este mes</a>
<a href="{{ route('reportes.general', ['desde' => today()->subMonth()->startOfMonth()->toDateString(), 'hasta' => today()->subMonth()->endOfMonth()->toDateString()]) }}" class="px-3 py-1.5 min-h-[36px] inline-flex items-center rounded-full border border-slate-200 hover:border-emerald-300">Mes anterior</a>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold mb-3">Estadísticas del periodo ({{ $estadisticas['dias_rango'] }} día(s))</h2>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-[13px]">
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Promedio diario de ingresos</p><p class="font-semibold text-[#064E3B] text-lg mt-0.5">Bs {{ number_format($estadisticas['prom_ingresos'], 0) }}</p><p class="text-[11px] text-slate-400 mt-0.5">{{ $estadisticas['dias_con_mov'] }} día(s) con movimiento</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Promedio diario de egresos</p><p class="font-semibold text-lg mt-0.5">Bs {{ number_format($estadisticas['prom_egresos'], 0) }}</p><p class="text-[11px] text-slate-400 mt-0.5">{{ $estadisticas['num_egresos'] }} egreso(s) en total</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Ticket promedio de ingreso</p><p class="font-semibold text-emerald-700 text-lg mt-0.5">Bs {{ number_format($estadisticas['ticket_promedio'], 0) }}</p><p class="text-[11px] text-slate-400 mt-0.5">{{ $estadisticas['num_ingresos'] }} ingreso(s) · egreso prom. Bs {{ number_format($estadisticas['egreso_promedio'], 0) }}</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Mejor día (ingresos)</p><p class="font-semibold text-lg mt-0.5">{{ $estadisticas['mejor_dia'] && $estadisticas['mejor_dia']['ingresos'] > 0 ? $estadisticas['mejor_dia']['fecha']->format('d/m/Y') : '—' }}</p><p class="text-[11px] text-slate-400 mt-0.5">{{ $estadisticas['mejor_dia'] && $estadisticas['mejor_dia']['ingresos'] > 0 ? 'Bs ' . number_format($estadisticas['mejor_dia']['ingresos'], 0) : 'Sin ingresos en el periodo' }}</p></div>
</div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ingresos</p><p class="text-xl font-semibold text-emerald-700 mt-0.5">Bs {{ number_format($totalIngresos, 0) }}</p><p class="text-[11px] text-slate-400 mt-1">Reservas Bs {{ number_format($cobrosReserva, 0) }} · Manuales Bs {{ number_format($ingresosManuales, 0) }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Egresos</p><p class="text-xl font-semibold text-red-600 mt-0.5">Bs {{ number_format($totalEgresos, 0) }}</p><p class="text-[11px] text-slate-400 mt-1">{{ $egresos->count() }} movimiento(s)</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Balance</p><p class="text-xl font-semibold {{ $balance >= 0 ? 'text-[#064E3B]' : 'text-red-600' }} mt-0.5">Bs {{ number_format($balance, 0) }}</p><p class="text-[11px] text-slate-400 mt-1">{{ $cierres->count() }} cierre(s) · Dif. Bs {{ number_format($diferencias, 0) }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ocupación actual</p><p class="text-xl font-semibold mt-0.5">{{ $porcentaje }}%</p><p class="text-[11px] text-slate-400 mt-1">{{ $porEstadoHab['ocupada'] ?? 0 }} ocup. · {{ $libres->count() }} libres · {{ $porEstadoHab['limpieza'] ?? 0 }} limpieza · {{ $porEstadoHab['mantenimiento'] ?? 0 }} mant.</p></div>
</div>

<div class="grid lg:grid-cols-2 gap-4">
<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold mb-3">Por método de cobro/pago</h2>
<div class="space-y-2 text-[13px]">
@foreach ($porMetodo as $fila)
<div class="flex items-center justify-between gap-2"><span class="text-slate-600">{{ $fila['etiqueta'] }}</span><span><span class="text-emerald-700 font-medium">+Bs {{ number_format($fila['ingresos'], 0) }}</span> <span class="text-slate-300">/</span> <span class="text-red-600 font-medium">−Bs {{ number_format($fila['egresos'], 0) }}</span></span></div>
@endforeach
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold mb-3">Movimiento por día</h2>
<div class="space-y-1.5 max-h-[220px] overflow-y-auto pr-1">
@foreach ($porDia as $d)
<div class="flex items-center gap-2 text-[12px]">
<span class="w-14 shrink-0 text-slate-500">{{ $d['fecha']->format('d/m') }}</span>
<div class="flex-1 h-4 rounded bg-slate-100 overflow-hidden flex">
<div class="bg-emerald-500 h-full" style="width:{{ $maxDia > 0 ? round($d['ingresos'] / $maxDia * 50) : 0 }}%"></div>
<div class="bg-red-400 h-full" style="width:{{ $maxDia > 0 ? round($d['egresos'] / $maxDia * 50) : 0 }}%"></div>
</div>
<span class="w-32 shrink-0 text-right text-slate-600">+{{ number_format($d['ingresos'], 0) }} / −{{ number_format($d['egresos'], 0) }}</span>
</div>
@endforeach
</div>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Ingresos y egresos ({{ $movimientos->count() }})</h2><span class="text-[13px] text-slate-500">Balance <span class="font-semibold {{ $balance >= 0 ? 'text-emerald-700' : 'text-red-600' }}">Bs {{ number_format($balance, 0) }}</span></span></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[720px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Fecha</th><th class="px-3 py-2.5 font-medium">Concepto</th><th class="px-3 py-2.5 font-medium">Tipo</th><th class="px-3 py-2.5 font-medium">Método</th><th class="px-3 py-2.5 font-medium">Registró</th><th class="px-3 py-2.5 font-medium text-right">Monto</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($movimientos as $m)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-[13px] whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td><td class="px-3 py-2.5">{{ $m->concepto }}@if($m->pago?->reserva?->codigo)<span class="block text-[11px] text-slate-400">{{ $m->pago->reserva->codigo }} · {{ $m->pago->reserva->huesped->nombre_completo ?? '' }}</span>@endif</td><td class="px-3 py-2.5"><span class="text-[11px] px-2 py-0.5 rounded-full border font-medium {{ $m->tipo === 'ingreso' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-600 border-red-200' }}">{{ ucfirst($m->tipo) }}</span></td><td class="px-3 py-2.5 capitalize text-slate-600">{{ $m->metodo }}</td><td class="px-3 py-2.5 text-slate-500 text-[13px]">{{ $m->usuario->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 font-semibold text-right {{ $m->tipo === 'ingreso' ? 'text-emerald-700' : 'text-red-600' }}">{{ $m->tipo === 'ingreso' ? '+' : '−' }}Bs {{ number_format($m->monto, 0) }}</td></tr>
@empty
<tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Sin movimientos en este periodo.</td></tr>
@endforelse
</tbody>
</table></div>
</div>

<div class="grid lg:grid-cols-2 gap-4">
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Habitaciones ocupadas ({{ $ocupadas->count() }})</h2></div>
<ul class="divide-y divide-slate-100 text-sm max-h-[300px] overflow-y-auto">
@forelse ($ocupadas as $h)
@php $r = $h->reservas->first(); @endphp
<li class="px-4 py-2.5 flex items-center justify-between gap-2"><span><span class="font-semibold">Hab. {{ $h->numero }}</span><span class="block text-[12px] text-slate-500">{{ $r?->huesped?->nombre_completo ?? '—' }} · {{ $r?->codigo ?? '' }}</span></span><span class="text-[12px] text-slate-500">{{ $h->piso?->nombre }}</span></li>
@empty
<li class="px-4 py-6 text-center text-slate-400">Ninguna ocupada.</li>
@endforelse
</ul>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Habitaciones libres ({{ $libres->count() }})</h2></div>
<ul class="divide-y divide-slate-100 text-sm max-h-[300px] overflow-y-auto">
@forelse ($libres as $h)
<li class="px-4 py-2.5 flex items-center justify-between gap-2"><span class="font-medium">Hab. {{ $h->numero }} <span class="text-[12px] text-slate-400 capitalize">· {{ $h->tipo }} · hasta {{ $h->capacidad }}</span></span><span class="font-semibold text-[#064E3B]">Bs {{ number_format($h->precio, 0) }}</span></li>
@empty
<li class="px-4 py-6 text-center text-slate-400">Sin habitaciones libres.</li>
@endforelse
</ul>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Reservas con llegada en el periodo ({{ $reservas->count() }})</h2><span class="text-[13px] text-slate-500">Total Bs {{ number_format($reservasTotal, 0) }} · Cobrado Bs {{ number_format($reservasCobrado, 0) }}</span></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[720px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Código</th><th class="px-3 py-2.5 font-medium">Huésped</th><th class="px-3 py-2.5 font-medium">Habs.</th><th class="px-3 py-2.5 font-medium">Fechas</th><th class="px-3 py-2.5 font-medium">Estado</th><th class="px-3 py-2.5 font-medium text-right">Total</th><th class="px-3 py-2.5 font-medium text-right">Cobrado</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($reservas as $r)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-xs font-mono">{{ $r->codigo }}</td><td class="px-3 py-2.5 font-medium">{{ $r->huesped->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 text-slate-600">{{ $r->detalles->count() > 1 ? $r->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') : ($r->habitacion->numero ?? '—') }}</td><td class="px-3 py-2.5 text-slate-500 text-[13px] whitespace-nowrap">{{ $r->fecha_ingreso->format('d/m') }} → {{ $r->fecha_salida->format('d/m') }}</td><td class="px-3 py-2.5 capitalize text-[13px]">{{ str_replace('_', ' ', $r->estado) }}</td><td class="px-3 py-2.5 text-right font-medium">Bs {{ number_format($r->total, 0) }}</td><td class="px-3 py-2.5 text-right text-emerald-700">Bs {{ number_format($r->totalPagado(), 0) }}</td></tr>
@empty
<tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Sin llegadas en este periodo.</td></tr>
@endforelse
</tbody>
</table></div>
</div>

@if ($cierres->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Cierres de caja ({{ $cierres->count() }})</h2><span class="text-[13px] text-slate-500">Diferencia total <span class="font-semibold {{ $diferencias >= 0 ? 'text-emerald-700' : 'text-red-600' }}">Bs {{ number_format($diferencias, 0) }}</span></span></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[560px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Cierre</th><th class="px-3 py-2.5 font-medium">Apertura</th><th class="px-3 py-2.5 font-medium">Cerró</th><th class="px-3 py-2.5 font-medium text-right">Sistema</th><th class="px-3 py-2.5 font-medium text-right">Físico</th><th class="px-3 py-2.5 font-medium text-right">Diferencia</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($cierres as $c)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-[13px]">{{ $c->cerrada_en?->format('d/m/Y H:i') }}</td><td class="px-3 py-2.5 text-[13px]">{{ $c->usuarioApertura->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 text-[13px]">{{ $c->usuarioCierre->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 text-right">Bs {{ number_format($c->monto_sistema, 0) }}</td><td class="px-3 py-2.5 text-right">Bs {{ number_format($c->monto_cierre, 0) }}</td><td class="px-3 py-2.5 text-right font-semibold {{ (float) $c->diferencia >= 0 ? 'text-emerald-700' : 'text-red-600' }}">Bs {{ number_format($c->diferencia, 0) }}</td></tr>
@endforeach
</tbody>
</table></div>
</div>
@endif
@endsection
