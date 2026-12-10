@extends('layouts.app')
@section('titulo', 'Pagos · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Pagos</h1><p class="text-sm text-slate-500">{{ $pagos->total() }} en total</p></div>
<div class="flex gap-2">
<form method="GET" action="{{ route('pagos.indice') }}" class="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm"><i data-lucide="search" class="w-4 h-4 text-slate-400"></i><label class="sr-only" for="buscar-pago">Buscar por código o detalle</label><input id="buscar-pago" name="buscar" value="{{ $buscar }}" placeholder="Código o detalle…" aria-label="Buscar por código o detalle" class="outline-none text-sm w-36 placeholder:text-slate-500"></form>
<a href="{{ route('pagos.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Registrar pago</a>
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[680px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Fecha</th><th class="px-3 py-2.5 font-medium">Reserva</th><th class="px-3 py-2.5 font-medium">Huésped</th><th class="px-3 py-2.5 font-medium">Forma</th><th class="px-3 py-2.5 font-medium">Monto</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($pagos as $pago)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-[13px]">{{ $pago->fecha_pago?->format('d/m/Y H:i') }}</td><td class="px-3 py-2.5 text-slate-600">{{ $pago->reserva->codigo ?? '—' }}</td><td class="px-3 py-2.5">{{ $pago->reserva->huesped->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 text-slate-600 capitalize">{{ $pago->forma_pago }}</td><td class="px-3 py-2.5 font-semibold">Bs {{ number_format($pago->monto, 0) }}</td>
<td class="px-3 py-2.5 text-right"><a href="{{ route('pagos.comprobante', $pago) }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Comprobante</a></td></tr>
@empty
<tr><td colspan="6" class="px-4 py-8 text-center text-slate-600 text-sm">Sin pagos. Registra el primero con “Registrar pago”.</td></tr>
@endforelse
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100">{{ $pagos->links() }}</div>
</div>
@endsection
