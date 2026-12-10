@extends('layouts.app')
@section('titulo', 'Caja · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Caja</h1><p class="text-sm text-slate-500">Apertura, ingresos, egresos y cierre con responsable y hora</p></div>
<div class="flex items-center gap-2">
@if ($abierta)
<span class="text-[11px] font-bold tracking-wide bg-emerald-100 text-emerald-800 px-2.5 py-1 rounded-full">CAJA ABIERTA</span>
@else
<span class="text-[11px] font-bold tracking-wide bg-slate-200 text-slate-600 px-2.5 py-1 rounded-full">SIN CAJA ABIERTA</span>
@endif
</div>
</div>

@if ($abierta)
<div class="bg-white rounded-xl border border-slate-200 p-4">
<div class="flex flex-wrap items-start justify-between gap-2">
<div>
<p class="text-sm font-semibold text-slate-900">Caja #{{ $abierta->id }}</p>
<p class="text-xs text-slate-500 mt-0.5">Abierta por {{ $abierta->usuarioApertura?->nombre_completo }} · {{ $abierta->abierta_en?->format('d/m/Y H:i') }}</p>
@if ($abierta->observaciones)<p class="text-xs text-slate-500 mt-0.5">Nota: {{ $abierta->observaciones }}</p>@endif
</div>
<div class="flex gap-2">
<a href="{{ route('cajas.mostrar', $abierta) }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-[#022C22]">Ver movimientos</a>
<a href="{{ route('cajas.mostrar', $abierta) }}#cierre" class="bg-white border border-slate-300 text-slate-800 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:border-[#064E3B]">Cerrar caja</a>
</div>
</div>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-3">
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Apertura</p><p class="text-lg font-semibold mt-0.5">Bs {{ number_format($abierta->monto_apertura, 2) }}</p></div>
<div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3"><p class="text-xs text-emerald-800">Ingresos</p><p class="text-lg font-semibold text-emerald-900 mt-0.5">Bs {{ number_format($abierta->totalIngresos(), 2) }}</p></div>
<div class="rounded-lg bg-amber-50 border border-amber-200 p-3"><p class="text-xs text-amber-800">Egresos</p><p class="text-lg font-semibold text-amber-900 mt-0.5">Bs {{ number_format($abierta->totalEgresos(), 2) }}</p></div>
<div class="rounded-lg bg-[#064E3B] p-3"><p class="text-xs text-emerald-100">Efectivo esperado</p><p class="text-lg font-semibold text-white mt-0.5">Bs {{ number_format($abierta->esperadoEfectivo(), 2) }}</p></div>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold">Registrar movimiento</h2>
<form method="POST" action="{{ route('cajas.movimientos.guardar', $abierta) }}" class="mt-3 grid sm:grid-cols-2 lg:grid-cols-6 gap-2 text-[13px]">
@csrf
<label class="block"><span class="text-slate-600">Tipo</span><select name="tipo" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] bg-white"><option value="ingreso">Ingreso</option><option value="egreso">Egreso</option></select></label>
<label class="block lg:col-span-2"><span class="text-slate-600">Concepto *</span><input name="concepto" required placeholder="Ej. Pago hab. 401" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<label class="block"><span class="text-slate-600">Monto (Bs) *</span><input name="monto" type="number" min="0.01" step="0.01" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<label class="block"><span class="text-slate-600">Método</span><select name="metodo" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] bg-white"><option value="efectivo">Efectivo</option><option value="transferencia">Transferencia</option><option value="qr">QR</option><option value="tarjeta">Tarjeta</option></select></label>
<label class="block"><span class="text-slate-600">Referencia</span><input name="referencia" placeholder="Opcional" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<button class="sm:col-span-2 lg:col-span-6 bg-emerald-700 text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-emerald-800">Guardar movimiento</button>
</form>
</div>

@if ($abierta->movimientos->count())
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Últimos movimientos</h2><a href="{{ route('cajas.mostrar', $abierta) }}" class="text-[13px] text-emerald-800 hover:underline">Ver todos</a></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[600px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Hora</th><th class="px-3 py-2.5 font-medium">Concepto</th><th class="px-3 py-2.5 font-medium">Método</th><th class="px-3 py-2.5 font-medium">Usuario</th><th class="px-3 py-2.5 font-medium text-right">Monto</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($abierta->movimientos->take(6) as $movimiento)
<tr class="hover:bg-slate-50">
<td class="px-4 py-2.5 text-slate-500 text-xs">{{ $movimiento->created_at->format('H:i') }}</td>
<td class="px-3 py-2.5"><span class="text-[11px] font-semibold px-1.5 py-0.5 rounded {{ $movimiento->tipo === 'ingreso' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ ucfirst($movimiento->tipo) }}</span> {{ $movimiento->concepto }}@if ($movimiento->referencia)<span class="text-slate-400 text-xs"> · {{ $movimiento->referencia }}</span>@endif</td>
<td class="px-3 py-2.5 capitalize text-slate-600 text-[13px]">{{ $movimiento->metodo }}</td>
<td class="px-3 py-2.5 text-slate-600 text-[13px]">{{ $movimiento->usuario?->nombre_completo ?? '—' }}</td>
<td class="px-3 py-2.5 text-right font-semibold {{ $movimiento->tipo === 'ingreso' ? 'text-emerald-800' : 'text-amber-800' }}">{{ $movimiento->tipo === 'ingreso' ? '+' : '−' }} Bs {{ number_format($movimiento->monto, 2) }}</td>
</tr>
@endforeach
</tbody>
</table></div>
</div>
@endif
@else
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<h2 class="text-sm font-semibold">Abrir caja</h2>
<p class="text-[13px] text-slate-500 mt-1">Registra el efectivo inicial del turno. Quedará a tu nombre como responsable de apertura.</p>
<form method="POST" action="{{ route('cajas.abrir') }}" class="mt-3 space-y-3 text-[13px]">
@csrf
<label class="block"><span class="text-slate-600">Monto inicial (Bs) *</span><input name="monto_apertura" type="number" min="0" step="0.01" value="{{ old('monto_apertura', 0) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<label class="block"><span class="text-slate-600">Observaciones</span><input name="observaciones" value="{{ old('observaciones') }}" placeholder="Opcional" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<button class="w-full bg-emerald-700 text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-emerald-800">Abrir caja</button>
</form>
</div>
@endif

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Cierres anteriores</h2></div>
@if ($cerradas->count())
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[860px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Caja</th><th class="px-3 py-2.5 font-medium">Abrió</th><th class="px-3 py-2.5 font-medium">Cerró</th><th class="px-3 py-2.5 font-medium text-right">Apertura</th><th class="px-3 py-2.5 font-medium text-right">Ingresos</th><th class="px-3 py-2.5 font-medium text-right">Egresos</th><th class="px-3 py-2.5 font-medium text-right">Sistema</th><th class="px-3 py-2.5 font-medium text-right">Contado</th><th class="px-3 py-2.5 font-medium text-right">Diferencia</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($cerradas as $caja)
<tr class="hover:bg-slate-50">
<td class="px-4 py-2.5 font-medium">#{{ $caja->id }}</td>
<td class="px-3 py-2.5 text-[13px] text-slate-600">{{ $caja->usuarioApertura?->nombre_completo }}<span class="block text-[11px] text-slate-400">{{ $caja->abierta_en?->format('d/m/Y H:i') }}</span></td>
<td class="px-3 py-2.5 text-[13px] text-slate-600">{{ $caja->usuarioCierre?->nombre_completo }}<span class="block text-[11px] text-slate-400">{{ $caja->cerrada_en?->format('d/m/Y H:i') }}</span></td>
<td class="px-3 py-2.5 text-right">{{ number_format($caja->monto_apertura, 2) }}</td>
<td class="px-3 py-2.5 text-right text-emerald-800">{{ number_format($caja->totalIngresos(), 2) }}</td>
<td class="px-3 py-2.5 text-right text-amber-800">{{ number_format($caja->totalEgresos(), 2) }}</td>
<td class="px-3 py-2.5 text-right">{{ number_format($caja->monto_sistema, 2) }}</td>
<td class="px-3 py-2.5 text-right font-medium">{{ number_format($caja->monto_cierre, 2) }}</td>
<td class="px-3 py-2.5 text-right font-semibold {{ (float) $caja->diferencia === 0.0 ? 'text-emerald-700' : 'text-red-600' }}">{{ (float) $caja->diferencia > 0 ? '+' : '' }}{{ number_format($caja->diferencia, 2) }}</td>
<td class="px-3 py-2.5 text-right"><a href="{{ route('cajas.mostrar', $caja) }}" class="text-[13px] text-emerald-800 hover:underline">Ver</a></td>
</tr>
@endforeach
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100">{{ $cerradas->links() }}</div>
@else
<div class="p-5 text-[13px] text-slate-500">Todavía no hay cierres registrados.</div>
@endif
</div>
@endsection
