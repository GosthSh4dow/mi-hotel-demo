@extends('layouts.app')
@section('titulo', 'Reporte de ingresos · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Reporte de ingresos</h1><p class="text-sm text-slate-500">Total: Bs {{ number_format($total, 0) }}</p></div>
<a href="{{ route('reportes.ingresos.pdf', ['desde' => $desde, 'hasta' => $hasta]) }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Exportar PDF</a>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-4">
<form method="GET" action="{{ route('reportes.ingresos') }}" class="flex flex-wrap items-end gap-3 text-[13px]">
<label class="block"><span class="text-slate-600">Desde</span><input name="desde" type="date" value="{{ $desde }}" class="mt-1 border border-slate-200 rounded-lg px-3 py-2"></label>
<label class="block"><span class="text-slate-600">Hasta</span><input name="hasta" type="date" value="{{ $hasta }}" class="mt-1 border border-slate-200 rounded-lg px-3 py-2"></label>
<button class="bg-slate-900 text-white px-4 py-2 rounded-lg hover:bg-slate-700">Filtrar</button>
</form>
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
@foreach (['efectivo' => 'Efectivo', 'tarjeta' => 'Tarjeta', 'transferencia' => 'Transferencia'] as $forma => $etiqueta)
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">{{ $etiqueta }}</p><p class="text-xl font-semibold mt-0.5">Bs {{ number_format($porForma[$forma] ?? 0, 0) }}</p></div>
@endforeach
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[640px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Fecha</th><th class="px-3 py-2.5 font-medium">Reserva</th><th class="px-3 py-2.5 font-medium">Huésped</th><th class="px-3 py-2.5 font-medium">Forma</th><th class="px-3 py-2.5 font-medium text-right">Monto</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@foreach ($pagos as $pago)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-[13px]">{{ $pago->fecha_pago?->format('d/m/Y') }}</td><td class="px-3 py-2.5 text-slate-600">{{ $pago->reserva->codigo ?? '—' }}</td><td class="px-3 py-2.5">{{ $pago->reserva->huesped->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 capitalize text-slate-600">{{ $pago->forma_pago }}</td><td class="px-3 py-2.5 font-semibold text-right">Bs {{ number_format($pago->monto, 0) }}</td></tr>
@endforeach
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100 flex justify-between text-sm"><span class="text-slate-500">Total del periodo</span><span class="font-semibold text-[#064E3B] text-lg">Bs {{ number_format($total, 0) }}</span></div>
</div>
@endsection
