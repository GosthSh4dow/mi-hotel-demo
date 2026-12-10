@extends('layouts.app')
@section('titulo', 'Pisos · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Pisos</h1><p class="text-sm text-slate-500">Cada habitación pertenece a un piso</p></div>
@if (auth()->user()->esAdmin())
<a href="{{ route('pisos.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Nuevo piso</a>
@endif
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[560px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Nombre</th><th class="px-3 py-2.5 font-medium">Descripción</th><th class="px-3 py-2.5 font-medium text-center">Habitaciones</th><th class="px-3 py-2.5 font-medium text-center">Libres</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($pisos as $piso)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 font-medium">{{ $piso->nombre }}</td><td class="px-3 py-2.5 text-slate-500">{{ $piso->descripcion ?? '—' }}</td><td class="px-3 py-2.5 text-center">{{ $piso->habitaciones_count }}</td><td class="px-3 py-2.5 text-center font-semibold text-emerald-800">{{ $piso->libres }}</td>
<td class="px-3 py-2.5 text-right whitespace-nowrap">
@if (auth()->user()->esAdmin())
<a href="{{ route('pisos.editar', $piso) }}" class="inline-flex items-center justify-center px-3 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Editar</a>
@else
<a href="{{ route('habitaciones.indice', ['piso' => $piso->id]) }}" class="inline-flex items-center justify-center px-3 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Ver</a>
@endif
</td></tr>
@empty
<tr><td colspan="5" class="px-4 py-8 text-center text-slate-600 text-sm">Sin pisos.</td></tr>
@endforelse
</tbody>
</table></div>
</div>
@endsection
