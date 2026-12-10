@extends('layouts.app')
@section('titulo', 'Habitaciones · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Habitaciones por piso</h1><p class="text-sm text-slate-500">{{ $libres }} libres · revisa limpieza y ocupaciones</p></div>
<div class="flex gap-2">
<form method="GET" action="{{ route('habitaciones.indice') }}" class="flex gap-1.5 bg-white border border-slate-200 rounded-lg p-1 text-[13px]" role="group" aria-label="Filtrar por piso">
<button name="piso" value="" aria-pressed="{{ $pisoId ? 'false' : 'true' }}" class="px-4 py-2.5 min-h-[44px] rounded-md {{ $pisoId ? 'text-slate-600 hover:bg-slate-100' : 'bg-[#064E3B] text-white font-medium' }}">Todos</button>
@foreach ($pisos as $unPiso)
<button name="piso" value="{{ $unPiso->id }}" aria-pressed="{{ (string) $pisoId === (string) $unPiso->id ? 'true' : 'false' }}" class="px-4 py-2.5 min-h-[44px] rounded-md {{ (string) $pisoId === (string) $unPiso->id ? 'bg-[#064E3B] text-white font-medium' : 'text-slate-600 hover:bg-slate-100' }}">{{ $unPiso->nombre }}</button>
@endforeach
</form>
@if (auth()->user()->esAdmin())
<a href="{{ route('pisos.crear') }}" class="bg-white border border-slate-300 text-slate-800 text-sm font-medium px-4 py-2 rounded-lg hover:border-[#064E3B]">Crear piso</a>
@endif
<a href="{{ route('habitaciones.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Nueva habitación</a>
</div>
</div>
<div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600 bg-white border border-slate-200 rounded-lg px-3 py-2">
<span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Libre</span>
<span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#064E3B]"></span>Reservada</span>
<span class="flex items-center gap-1.5 font-medium text-slate-800"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>Ocupada</span>
<span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Limpieza</span>
<span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>Mantención</span>
<span class="hidden sm:flex items-center gap-1 text-slate-500"><i data-lucide="shower-head" class="w-3.5 h-3.5"></i>Ducha privada</span>
<span class="hidden sm:flex items-center gap-1 text-amber-600"><i data-lucide="users" class="w-3.5 h-3.5"></i>Compartida</span>
</div>
@foreach ($habitaciones as $pisoNombre => $lista)
<div class="bg-white rounded-xl border border-slate-200 p-4">
<div class="flex items-center justify-between text-xs text-slate-500 mb-3"><span class="tracking-widest">ALA NORTE</span><span class="font-semibold text-slate-800 text-[13px]">{{ $pisoNombre }} · {{ $lista->count() }} hab.</span><span>ESCALERA</span></div>
<div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
@foreach ($lista as $habitacion)
@php $ocupada = $habitacion->estado === 'ocupada'; $todasReservas = $habitacion->reservas->concat($habitacion->reservaDetalles->map->reserva->filter()); $actual = $todasReservas->first(); $reservada = ! $ocupada && $habitacion->estado === 'disponible' && $todasReservas->isNotEmpty(); @endphp
<div class="relative text-left rounded-[10px] border border-slate-200 border-l-4 p-2.5 min-h-[112px] {{ $ocupada ? 'bg-slate-800 !border-red-500 text-white' : 'bg-white' }} {{ $reservada ? 'bg-slate-50' : '' }} {{ $habitacion->estado === 'disponible' && ! $reservada ? 'border-l-emerald-500' : '' }} {{ $reservada ? 'border-l-[#064E3B]' : '' }} {{ $habitacion->estado === 'limpieza' ? 'border-l-amber-500 bg-amber-50' : '' }} {{ $habitacion->estado === 'mantenimiento' ? 'border-l-red-400 bg-red-50/60' : '' }} {{ $habitacion->esSuite() && ! $ocupada ? 'sm:col-span-2' : '' }}">
@if ($ocupada)<span class="absolute top-0 right-0 text-[10px] font-bold tracking-wide bg-red-600 text-white px-2 py-0.5 rounded-bl-lg rounded-tr-[10px]">OCUPADA</span>@elseif ($reservada)<span class="absolute top-0 right-0 text-[10px] font-bold tracking-wide bg-[#064E3B] text-white px-2 py-0.5 rounded-bl-lg rounded-tr-[10px]">RESERVADA</span>@endif
<div class="flex items-center justify-between gap-1 {{ $ocupada ? 'pt-3' : '' }}"><span class="text-[15px] font-semibold {{ $ocupada ? 'text-white' : 'text-slate-900' }}">{{ $habitacion->numero }}</span>@if ($habitacion->esSuite() && ! $ocupada)<span class="text-[10px] font-bold bg-[#064E3B] text-white px-1.5 py-0.5 rounded">SUITE</span>@endif</div>
<p class="text-[11px] {{ $ocupada ? 'text-slate-300' : 'text-slate-500' }} mt-0.5 capitalize">{{ $habitacion->tipo }} · {{ $habitacion->capacidad }} pers.</p>
<div class="flex items-center justify-between mt-1"><span class="text-[15px] font-semibold {{ $ocupada ? 'text-amber-300' : 'text-[#064E3B]' }}">Bs {{ number_format($habitacion->precio, 0) }}</span><span class="flex items-center gap-1 text-[11px] {{ $habitacion->bano === 'privado' ? ($ocupada ? 'text-slate-300' : 'text-slate-500') : 'text-amber-600 font-medium' }}"><i data-lucide="{{ $habitacion->bano === 'privado' ? 'shower-head' : 'users' }}" class="w-3.5 h-3.5"></i>{{ $habitacion->bano === 'privado' ? 'Priv.' : 'Comp.' }}</span></div>
@if ($ocupada && $actual)<p class="text-[12px] font-medium text-white truncate mt-0.5">{{ $actual->huesped->nombre_completo ?? 'Ocupada' }}</p>@endif
@if ($reservada && $actual)<p class="text-[11px] text-[#064E3B] truncate mt-0.5">{{ $actual->huesped->nombre_completo }} · {{ $actual->fecha_ingreso->format('d/m') }}</p>@endif
<a href="{{ route('habitaciones.editar', $habitacion) }}" class="block text-center text-sm mt-2 px-4 py-2.5 min-h-[44px] rounded-lg border {{ $ocupada ? 'border-slate-600 text-slate-200 hover:bg-slate-700' : 'border-slate-300 text-slate-800 hover:border-[#064E3B]' }}">Editar</a>
</div>
@endforeach
</div>
<div class="text-center text-[11px] tracking-[0.25em] text-slate-400 mt-2.5">PASILLO</div>
</div>
@endforeach
@endsection
