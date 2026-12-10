@extends('layouts.app')
@section('titulo', 'Check-out · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Check-out</h1><p class="text-sm text-slate-500">Estadías en curso · al confirmar, la habitación pasa a limpieza</p></div>
<span class="text-[13px] text-slate-500">{{ $reservas->count() }} en curso</span>
</div>
@forelse ($reservas as $reserva)
@php $saldo = $reserva->saldo(); $hoy = $reserva->fecha_salida->isToday(); $vencida = $reserva->fecha_salida->lt(today()); @endphp
<div class="bg-white rounded-xl border {{ $hoy ? 'border-amber-400' : 'border-slate-200' }} p-4">
<div class="flex flex-wrap items-start gap-3 justify-between">
<div class="min-w-0">
<div class="flex items-center gap-2 flex-wrap">
<span class="text-lg font-semibold">@if($reserva->detalles->count() > 1){{ $reserva->detalles->count() }} habs. ({{ $reserva->detalles->map(fn($d) => $d->habitacion?->numero)->filter()->implode(', ') }})@else Hab. {{ $reserva->habitacion?->numero }}@endif</span>
<span class="text-[11px] font-semibold rounded-full px-2 py-0.5 {{ $hoy ? 'bg-amber-100 text-amber-800' : ($vencida ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-800') }}">{{ $hoy ? 'SALE HOY' : ($vencida ? 'SALIDA VENCIDA' : 'EN CURSO') }}</span>
<span class="text-xs text-slate-400">{{ $reserva->codigo }}</span>
</div>
<p class="text-sm font-medium mt-1 truncate">{{ $reserva->huesped?->nombre_completo }}</p>
<p class="text-xs text-slate-500">CI {{ $reserva->huesped?->documento }} · {{ $reserva->personas }} pers. · Ingreso {{ $reserva->fecha_ingreso->format('d/m/Y') }} {{ $reserva->hora_ingreso ? substr($reserva->hora_ingreso, 0, 5) : '' }} · Salida {{ $reserva->fecha_salida->format('d/m/Y') }} {{ $reserva->hora_salida ? substr($reserva->hora_salida, 0, 5) : '' }}</p>
</div>
<div class="text-right">
<p class="text-xs text-slate-500">Total</p>
<p class="font-semibold">Bs {{ number_format($reserva->total, 0) }}</p>
<p class="text-xs mt-0.5 {{ $saldo > 0 ? 'text-red-600 font-medium' : 'text-emerald-700 font-medium' }}">{{ $saldo > 0 ? 'Saldo Bs ' . number_format($saldo, 0) : 'Pagado' }}</p>
</div>
</div>
<div class="flex gap-2 mt-3">
<a href="{{ route('reservas.mostrar', $reserva) }}" class="flex-1 text-center text-sm px-4 py-2.5 min-h-[44px] rounded-lg border border-slate-300 text-slate-800 hover:border-[#064E3B]">Ver ficha</a>
<form method="POST" action="{{ route('reservas.checkout', $reserva) }}" class="flex-1" onsubmit="return confirm('¿Confirmar el check-out de {{ $reserva->codigo }}?')">@csrf<button class="w-full bg-slate-900 text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-700">Check-out</button></form>
</div>
</div>
@empty
<div class="bg-white rounded-xl border border-slate-200 p-6 text-center">
<p class="text-sm font-medium text-slate-800">No hay estadías en curso</p>
<p class="text-[13px] text-slate-500 mt-1">Cuando hagas un check-in, la estadía aparecerá aquí para su salida.</p>
<a href="{{ route('reservas.ocupar') }}" class="inline-flex items-center gap-1.5 mt-3 bg-emerald-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg hover:bg-emerald-800">Ir a Check-in</a>
</div>
@endforelse
@endsection
