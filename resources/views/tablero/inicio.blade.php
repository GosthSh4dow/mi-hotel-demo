@extends('layouts.app')
@section('titulo', 'Tablero · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold text-slate-900">Buenos días, {{ auth()->user()->nombre }}</h1><p class="text-sm text-slate-500">Resumen de hoy</p></div>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ocupación</p><p class="text-2xl font-semibold mt-0.5">{{ $porcentaje }}%</p><p class="text-xs text-slate-500 mt-1">{{ $ocupadas }} de {{ $totalHab }} hab.</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Llegadas hoy</p><p class="text-2xl font-semibold mt-0.5">{{ $llegadas }}</p><p class="text-xs text-slate-500 mt-1">Salidas: {{ $salidas }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Libres</p><p class="text-2xl font-semibold mt-0.5 text-emerald-800">{{ $libres }}</p><p class="text-xs text-slate-500 mt-1">En limpieza: {{ $limpieza }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-4"><p class="text-xs text-slate-500">Ingresos mes</p><p class="text-2xl font-semibold mt-0.5">Bs {{ number_format($ingresosMes, 0) }}</p><p class="text-xs text-slate-500 mt-1">{{ $huespedes }} huéspedes</p></div>
</div>
<div class="grid lg:grid-cols-2 gap-4">
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Últimas reservas</h2><a href="{{ route('reservas.indice') }}" class="text-[13px] text-[#064E3B] hover:underline">Ver todas</a></div>
<ul class="divide-y divide-slate-100 text-sm">
@forelse ($ultimas as $reserva)
<li class="px-4 py-2.5 flex items-center gap-3"><span class="w-8 h-8 rounded-full bg-slate-100 grid place-items-center text-xs font-semibold text-slate-600 shrink-0">{{ substr($reserva->huesped->nombres ?? '?', 0, 1) }}</span><span class="min-w-0 flex-1"><span class="block font-medium text-slate-800 truncate">{{ $reserva->huesped->nombre_completo ?? '—' }}</span><span class="block text-xs text-slate-500">Hab. {{ $reserva->habitacion->numero ?? '—' }} · {{ $reserva->fecha_ingreso->format('d/m') }} → {{ $reserva->fecha_salida->format('d/m') }}</span></span><span class="text-[11px] px-2 py-0.5 rounded-full border border-slate-200 text-slate-600 capitalize">{{ $reserva->estado }}</span></li>
@empty
<li class="px-4 py-6 text-center text-slate-400 text-sm">Sin reservas todavía.</li>
@endforelse
</ul>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
<h2 class="text-sm font-semibold">Estado del hotel</h2>
<div><div class="flex justify-between text-[13px] mb-1.5"><span class="text-slate-600">Ocupación</span><span class="font-semibold">{{ $porcentaje }}%</span></div><div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-[#064E3B] rounded-full" style="width:{{ $porcentaje }}%"></div></div></div>
<div class="grid grid-cols-3 gap-2 text-center text-[13px]">
<div class="rounded-lg bg-emerald-50 border border-emerald-300 py-2.5"><p class="font-semibold text-emerald-800">{{ $libres }}</p><p class="text-xs text-emerald-800">Libres</p></div>
<div class="rounded-lg bg-amber-50 border border-amber-300 py-2.5"><p class="font-semibold text-amber-800">{{ $limpieza }}</p><p class="text-xs text-amber-800">Limpieza</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 py-2.5"><p class="font-semibold text-slate-700">{{ $ocupadas }}</p><p class="text-xs text-slate-500">Ocupadas</p></div>
</div>
@if ($enLimpieza->count())
<p class="text-[13px] text-slate-600">{{ $enLimpieza->pluck('numero')->join(', ') }} en limpieza, estarán listas pronto.</p>
@endif
</div>
</div>
@endsection
