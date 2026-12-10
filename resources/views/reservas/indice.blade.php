@extends('layouts.app')
@section('titulo', 'Reservas · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Reservas</h1><p class="text-sm text-slate-500">{{ $reservas->total() }} en total</p></div>
<div class="flex gap-2">
<form method="GET" action="{{ route('reservas.indice') }}" class="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm"><i data-lucide="search" class="w-4 h-4 text-slate-400"></i><label class="sr-only" for="buscar-reserva">Buscar por código o huésped</label><input id="buscar-reserva" name="buscar" value="{{ $buscar }}" placeholder="Código o huésped…" aria-label="Buscar por código o huésped" class="outline-none text-sm w-36 placeholder:text-slate-500"></form>
<form method="GET" action="{{ route('reservas.indice') }}"><input type="hidden" name="buscar" value="{{ $buscar }}"><label class="sr-only" for="f-estado">Filtrar por estado</label><select id="f-estado" name="estado" aria-label="Filtrar por estado" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-lg text-sm px-3 py-2.5 min-h-[44px]"><option value="">Todos</option><option value="pendiente" @selected($estado === 'pendiente')>Pendiente</option><option value="confirmada" @selected($estado === 'confirmada')>Confirmada</option><option value="en_curso" @selected($estado === 'en_curso')>En curso</option><option value="finalizada" @selected($estado === 'finalizada')>Finalizada</option><option value="cancelada" @selected($estado === 'cancelada')>Cancelada</option></select></form>
<a href="{{ route('reservas.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Nueva reserva</a>
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[760px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Código</th><th class="px-3 py-2.5 font-medium">Huésped</th><th class="px-3 py-2.5 font-medium">Hab.</th><th class="px-3 py-2.5 font-medium">Fechas</th><th class="px-3 py-2.5 font-medium">Total</th><th class="px-3 py-2.5 font-medium">Estado</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($reservas as $reserva)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-xs font-mono">{{ $reserva->codigo }}</td><td class="px-3 py-2.5 font-medium">{{ $reserva->huesped->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5 text-slate-600">@if($reserva->detalles->count() > 1){{ $reserva->detalles->count() }} habs. ({{ $reserva->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') }})@else{{ $reserva->habitacion->numero ?? '—' }}@endif</td><td class="px-3 py-2.5 text-slate-500 whitespace-nowrap text-[13px]">{{ $reserva->fecha_ingreso->format('d/m') }} → {{ $reserva->fecha_salida->format('d/m') }}</td><td class="px-3 py-2.5 font-semibold">Bs {{ number_format($reserva->total, 0) }}</td><td class="px-3 py-2.5"><span class="text-[11px] px-2 py-0.5 rounded-full border capitalize {{ $reserva->estado === 'en_curso' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : ($reserva->estado === 'confirmada' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-600 border-slate-200') }}">{{ str_replace('_', ' ', $reserva->estado) }}</span></td>
<td class="px-3 py-2.5 text-right"><a href="{{ route('reservas.mostrar', $reserva) }}" class="inline-flex items-center justify-center px-4 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Ver</a></td></tr>
@empty
<tr><td colspan="7" class="px-4 py-8 text-center text-slate-600 text-sm">Sin reservas. Crea la primera con “Nueva reserva”.</td></tr>
@endforelse
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100">{{ $reservas->links() }}</div>
</div>
@endsection
