@extends('layouts.app')
@section('titulo', 'Reporte de ocupación · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Reporte de ocupación</h1><p class="text-sm text-slate-500">{{ $porcentaje }}% ocupado · {{ $total }} habitaciones</p></div>
<a href="{{ route('reportes.ocupacion.pdf') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Exportar PDF</a>
</div>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Total</p><p class="text-2xl font-semibold mt-0.5">{{ $total }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ocupadas</p><p class="text-2xl font-semibold mt-0.5">{{ $porEstado['ocupada'] ?? 0 }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Libres</p><p class="text-2xl font-semibold mt-0.5 text-emerald-800">{{ $porEstado['disponible'] ?? 0 }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Limpieza</p><p class="text-2xl font-semibold mt-0.5 text-amber-700">{{ $porEstado['limpieza'] ?? 0 }}</p></div>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold mb-2">Por piso</h2>
<div class="grid sm:grid-cols-3 gap-2 text-[13px]">
@foreach ($porPiso->groupBy('piso') as $nombre => $filas)
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="font-semibold">{{ $nombre }}</p><p class="text-slate-600 mt-1">@foreach ($filas as $fila)<span class="capitalize">{{ $fila->estado }}: {{ $fila->cantidad }}</span>{{ !$loop->last ? ' · ' : '' }}@endforeach</p></div>
@endforeach
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Reservas activas (confirmadas y en curso)</h2></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[640px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Código</th><th class="px-3 py-2.5 font-medium">Huésped</th><th class="px-3 py-2.5 font-medium">Hab.</th><th class="px-3 py-2.5 font-medium">Fechas</th><th class="px-3 py-2.5 font-medium">Estado</th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($activas as $reserva)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 text-slate-500 text-xs font-mono">{{ $reserva->codigo }}</td><td class="px-3 py-2.5 font-medium">{{ $reserva->huesped->nombre_completo ?? '—' }}</td><td class="px-3 py-2.5">{{ $reserva->detalles->count() > 1 ? $reserva->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') : ($reserva->habitacion->numero ?? '—') }}</td><td class="px-3 py-2.5 text-slate-500 text-[13px]">{{ $reserva->fecha_ingreso->format('d/m') }} → {{ $reserva->fecha_salida->format('d/m') }}</td><td class="px-3 py-2.5 capitalize text-[13px]">{{ str_replace('_', ' ', $reserva->estado) }}</td></tr>
@empty
<tr><td colspan="5" class="px-4 py-8 text-center text-slate-400">Sin reservas activas.</td></tr>
@endforelse
</tbody>
</table></div>
</div>
@endsection
