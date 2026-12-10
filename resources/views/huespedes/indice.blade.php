@extends('layouts.app')
@section('titulo', 'Huéspedes · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Huéspedes</h1><p class="text-sm text-slate-500">Búsqueda por nombre o documento</p></div>
<div class="flex gap-2">
<form method="GET" action="{{ route('huespedes.indice') }}" class="flex items-center gap-2 bg-white border border-slate-200 rounded-lg px-3 py-2 text-sm"><i data-lucide="search" class="w-4 h-4 text-slate-400"></i><label class="sr-only" for="buscar-huesped">Buscar por nombre o documento</label><input id="buscar-huesped" name="buscar" value="{{ $buscar }}" placeholder="Buscar…" aria-label="Buscar por nombre o documento" class="outline-none text-sm w-36 placeholder:text-slate-500"></form>
<a href="{{ route('huespedes.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Nuevo huésped</a>
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[680px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Nombre</th><th class="px-3 py-2.5 font-medium">Documento</th><th class="px-3 py-2.5 font-medium">Celular</th><th class="px-3 py-2.5 font-medium">Tipo</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($huespedes as $huesped)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 font-medium">{{ $huesped->nombre_completo }}</td><td class="px-3 py-2.5 text-slate-600">{{ $huesped->documento }}</td><td class="px-3 py-2.5 text-slate-600">{{ $huesped->celular ?? '—' }}</td><td class="px-3 py-2.5 text-slate-500 text-[13px] capitalize">{{ $huesped->tipo }}</td>
<td class="px-3 py-2.5 text-right whitespace-nowrap"><a href="{{ route('huespedes.editar', $huesped) }}" class="inline-flex items-center justify-center px-3 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Editar</a></td></tr>
@empty
<tr><td colspan="5" class="px-4 py-8 text-center text-slate-600 text-sm">Sin huéspedes. Registra el primero con “Nuevo huésped”.</td></tr>
@endforelse
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100">{{ $huespedes->links() }}</div>
</div>
@endsection
