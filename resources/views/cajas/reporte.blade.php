@extends('layouts.app')
@section('titulo', 'Reporte mensual de caja · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div class="flex flex-wrap items-end gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Reporte mensual de caja</h1><p class="text-sm text-slate-500">{{ $etiquetaMes }} · {{ $movimientos->count() }} movimientos · {{ $cierres->count() }} cierres</p></div>
<div class="flex flex-wrap items-end gap-2">
<form method="GET" action="{{ route('cajas.reportes') }}" class="flex items-end gap-2 text-[13px]">
<label class="block"><span class="text-slate-600">Mes</span><input name="mes" type="month" value="{{ $mesParam }}" class="mt-1 border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] bg-white"></label>
<button class="bg-slate-900 text-white px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-700">Ver</button>
</form>
<a href="{{ route('cajas.reportes.pdf', ['mes' => $mesParam]) }}" class="bg-white border border-slate-200 text-slate-700 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl hover:border-emerald-300">PDF</a>
<a href="{{ route('cajas.reportes.excel', ['mes' => $mesParam]) }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl hover:bg-[#022C22]">Excel</a>
</div>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ingresos</p><p class="text-xl font-semibold mt-0.5 text-emerald-800">Bs {{ number_format($totalIngresos, 2) }}</p><p class="text-xs text-slate-500 mt-1">{{ $movimientos->where('tipo', 'ingreso')->count() }} movimientos</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Egresos</p><p class="text-xl font-semibold mt-0.5 text-amber-800">Bs {{ number_format($totalEgresos, 2) }}</p><p class="text-xs text-slate-500 mt-1">{{ $movimientos->where('tipo', 'egreso')->count() }} movimientos</p></div>
<div class="bg-[#064E3B] rounded-xl p-4"><p class="text-xs text-emerald-100">Balance del mes</p><p class="text-xl font-semibold mt-0.5 text-white">Bs {{ number_format($balance, 2) }}</p><p class="text-xs text-emerald-100 mt-1">{{ $totalIngresos > 0 ? round($balance / $totalIngresos * 100) : 0 }}% del ingreso</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Diferencia en cierres</p><p class="text-xl font-semibold mt-0.5 {{ $diferencias === 0.0 ? 'text-emerald-800' : 'text-red-600' }}">{{ $diferencias > 0 ? '+' : '' }}Bs {{ number_format($diferencias, 2) }}</p><p class="text-xs text-slate-500 mt-1">Sobrantes Bs {{ number_format($sobrantes, 2) }} · Faltantes Bs {{ number_format($faltantes, 2) }}</p></div>
</div>

<div class="grid lg:grid-cols-3 gap-4">
<div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-4">
<div class="flex flex-wrap items-center justify-between gap-2">
<h2 class="text-sm font-semibold">Flujo por día</h2>
<div class="flex items-center gap-3 text-[11px] text-slate-500"><span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span>Ingresos</span><span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-sm bg-amber-400"></span>Egresos</span></div>
</div>
<div class="mt-4 overflow-x-auto">
<div class="flex items-end gap-1 h-44 min-w-[640px]">
@foreach ($porDia as $dia)
@php $altoIngreso = $dia['ingresos'] > 0 ? max(3, round($dia['ingresos'] / $maxDia * 100)) : 0; $altoEgreso = $dia['egresos'] > 0 ? max(3, round($dia['egresos'] / $maxDia * 100)) : 0; @endphp
<div class="flex-1 min-w-[14px] flex flex-col items-center justify-end" title="Día {{ $dia['dia'] }} · Ingresos Bs {{ number_format($dia['ingresos'], 2) }} · Egresos Bs {{ number_format($dia['egresos'], 2) }}">
<div class="flex items-end gap-[2px] w-full justify-center h-36">
<div class="w-1/2 bg-emerald-500 rounded-t" style="height: {{ $altoIngreso }}%"></div>
<div class="w-1/2 bg-amber-400 rounded-t" style="height: {{ $altoEgreso }}%"></div>
</div>
<span class="text-[9px] text-slate-400 mt-1">{{ $dia['dia'] }}</span>
</div>
@endforeach
</div>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold">Por método</h2>
<div class="mt-3 space-y-2 text-[13px]">
@foreach ($porMetodo as $metodo)
<div class="rounded-lg border border-slate-200 p-2.5">
<div class="flex justify-between"><span class="font-medium">{{ $metodo['etiqueta'] }}</span><span class="font-semibold {{ $metodo['ingresos'] - $metodo['egresos'] >= 0 ? 'text-emerald-800' : 'text-amber-800' }}">Bs {{ number_format($metodo['ingresos'] - $metodo['egresos'], 2) }}</span></div>
<div class="flex justify-between text-[11px] text-slate-500 mt-0.5"><span>Ingresos Bs {{ number_format($metodo['ingresos'], 2) }}</span><span>Egresos Bs {{ number_format($metodo['egresos'], 2) }}</span></div>
</div>
@endforeach
</div>
<div class="mt-3 rounded-lg bg-slate-50 border border-slate-200 p-2.5 text-[13px] space-y-1">
<div class="flex justify-between"><span class="text-slate-600">Cobros de reservas</span><span class="font-medium">Bs {{ number_format($cobrosReserva, 2) }}</span></div>
<div class="flex justify-between"><span class="text-slate-600">Ingresos manuales</span><span class="font-medium">Bs {{ number_format($ingresosManuales, 2) }}</span></div>
<div class="flex justify-between"><span class="text-slate-600">Egresos</span><span class="font-medium">Bs {{ number_format($totalEgresos, 2) }}</span></div>
</div>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Cierres del mes</h2></div>
@if ($cierres->count())
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[760px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Caja</th><th class="px-3 py-2.5 font-medium">Cerró</th><th class="px-3 py-2.5 font-medium">Fecha y hora</th><th class="px-3 py-2.5 font-medium text-right">Sistema</th><th class="px-3 py-2.5 font-medium text-right">Contado</th><th class="px-3 py-2.5 font-medium text-right">Diferencia</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($cierres as $cierre)
<tr class="hover:bg-slate-50">
<td class="px-4 py-2.5 font-medium">#{{ $cierre->id }}<span class="block text-[11px] text-slate-400">Abrió {{ $cierre->usuarioApertura?->nombre_completo }}</span></td>
<td class="px-3 py-2.5 text-[13px] text-slate-600">{{ $cierre->usuarioCierre?->nombre_completo ?? '—' }}</td>
<td class="px-3 py-2.5 text-[13px] text-slate-600">{{ $cierre->cerrada_en?->format('d/m/Y H:i') }}</td>
<td class="px-3 py-2.5 text-right">Bs {{ number_format($cierre->monto_sistema, 2) }}</td>
<td class="px-3 py-2.5 text-right font-medium">Bs {{ number_format($cierre->monto_cierre, 2) }}</td>
<td class="px-3 py-2.5 text-right font-semibold {{ (float) $cierre->diferencia === 0.0 ? 'text-emerald-700' : 'text-red-600' }}">{{ (float) $cierre->diferencia > 0 ? '+' : '' }}{{ number_format($cierre->diferencia, 2) }}</td>
</tr>
@endforeach
</tbody>
</table></div>
@else
<div class="p-4 text-[13px] text-slate-500">Sin cierres registrados en este mes.</div>
@endif
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Movimientos del mes</h2></div>
@if ($movimientos->count())
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[820px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Fecha</th><th class="px-3 py-2.5 font-medium">Caja</th><th class="px-3 py-2.5 font-medium">Tipo</th><th class="px-3 py-2.5 font-medium">Concepto</th><th class="px-3 py-2.5 font-medium">Método</th><th class="px-3 py-2.5 font-medium">Usuario</th><th class="px-3 py-2.5 font-medium text-right">Monto</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($movimientos as $movimiento)
<tr class="hover:bg-slate-50">
<td class="px-4 py-2.5 text-slate-500 text-[13px]">{{ $movimiento->created_at->format('d/m H:i') }}</td>
<td class="px-3 py-2.5 text-slate-600">#{{ $movimiento->caja_id }}</td>
<td class="px-3 py-2.5"><span class="text-[11px] font-semibold px-1.5 py-0.5 rounded {{ $movimiento->tipo === 'ingreso' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ ucfirst($movimiento->tipo) }}</span></td>
<td class="px-3 py-2.5">{{ $movimiento->concepto }}@if ($movimiento->referencia)<span class="text-slate-400 text-xs"> · {{ $movimiento->referencia }}</span>@endif</td>
<td class="px-3 py-2.5 capitalize text-slate-600 text-[13px]">{{ $movimiento->metodo }}</td>
<td class="px-3 py-2.5 text-slate-600 text-[13px]">{{ $movimiento->usuario?->nombre_completo ?? '—' }}</td>
<td class="px-3 py-2.5 text-right font-semibold {{ $movimiento->tipo === 'ingreso' ? 'text-emerald-800' : 'text-amber-800' }}">{{ $movimiento->tipo === 'ingreso' ? '+' : '−' }} Bs {{ number_format($movimiento->monto, 2) }}</td>
</tr>
@endforeach
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100 flex flex-wrap justify-between gap-2 text-sm"><span class="text-slate-500">Ingresos Bs {{ number_format($totalIngresos, 2) }} · Egresos Bs {{ number_format($totalEgresos, 2) }}</span><span class="font-semibold text-[#064E3B] text-lg">Balance Bs {{ number_format($balance, 2) }}</span></div>
@else
<div class="p-4 text-[13px] text-slate-500">Sin movimientos registrados en este mes.</div>
@endif
</div>
@endsection
