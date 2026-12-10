@extends('layouts.app')
@section('titulo', 'Reserva ' . $reserva->codigo . ' · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><p class="text-xs tracking-widest uppercase text-slate-400">{{ $reserva->codigo }}</p><h1 class="text-xl font-semibold">Reserva · {{ $reserva->huesped->nombre_completo ?? '—' }}</h1></div>
<div class="flex gap-2">
@if (in_array($reserva->estado, ['pendiente', 'confirmada']))
<form method="POST" action="{{ route('reservas.checkin', $reserva) }}">@csrf<button class="bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-800">Check-in</button></form>
@endif
@if ($reserva->estado === 'en_curso')
<form method="POST" action="{{ route('reservas.checkout', $reserva) }}">@csrf<button class="bg-slate-900 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-slate-700">Check-out</button></form>
@endif
@if (in_array($reserva->estado, ['pendiente', 'confirmada']))
<form method="POST" action="{{ route('reservas.cancelar', $reserva) }}" onsubmit="return confirm('¿Cancelar esta reserva?')">@csrf<button class="border border-red-200 text-red-600 text-sm px-4 py-2 rounded-lg hover:bg-red-50">Cancelar</button></form>
@endif
<a href="{{ route('reservas.editar', $reserva) }}" class="border border-slate-200 text-sm px-4 py-2 rounded-lg hover:bg-slate-50">Editar</a>
</div>
</div>
<div class="grid lg:grid-cols-2 gap-4">
<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-2 text-sm">
<div class="flex justify-between"><span class="text-slate-500">Estado</span><span class="font-semibold capitalize">{{ str_replace('_', ' ', $reserva->estado) }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Huésped</span><span class="font-medium">{{ $reserva->huesped->nombre_completo ?? '—' }} · {{ $reserva->huesped->documento ?? '' }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Habitación</span><span class="font-medium text-right">@if($reserva->detalles->count() > 1){{ $reserva->detalles->count() }} habitaciones<ul class="mt-1 space-y-0.5">@foreach($reserva->detalles as $d)<li>Hab. {{ $d->habitacion->numero ?? '—' }} · {{ $d->personas }} pers. · Bs {{ number_format($d->subtotal, 0) }}</li>@endforeach</ul>@else Hab. {{ $reserva->habitacion->numero ?? '—' }} ({{ ucfirst($reserva->habitacion->tipo ?? '') }})@endif</span></div>
    <div class="flex justify-between"><span class="text-slate-500">Fechas</span><span>{{ $reserva->fecha_ingreso->format('d/m/Y') }} → {{ $reserva->fecha_salida->format('d/m/Y') }} · {{ $reserva->personas }} persona(s)</span></div>
    <div class="flex justify-between"><span class="text-slate-500">Horario</span><span>Llegada {{ $reserva->hora_ingreso ? substr($reserva->hora_ingreso, 0, 5) : '—' }} → Salida {{ $reserva->hora_salida ? substr($reserva->hora_salida, 0, 5) : '—' }}</span></div>
    <div class="flex justify-between gap-3"><span class="text-slate-500 shrink-0">Otros</span><span class="font-medium text-right">{{ $reserva->otros ?: '—' }}</span></div>
<div class="flex justify-between border-t border-slate-100 pt-2"><span class="text-slate-500">Total</span><span class="font-semibold text-[#064E3B] text-lg">Bs {{ number_format($reserva->total, 0) }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Pagado</span><span class="font-medium text-emerald-800">Bs {{ number_format($reserva->totalPagado(), 0) }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Saldo</span><span class="font-semibold {{ $reserva->saldo() > 0 ? 'text-red-600' : 'text-slate-800' }}">Bs {{ number_format($reserva->saldo(), 0) }}</span></div>
</div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between"><h2 class="text-sm font-semibold">Pagos</h2><a href="{{ route('pagos.crear', ['reserva_id' => $reserva->id]) }}" class="text-[13px] text-[#064E3B] font-medium hover:underline">Registrar pago</a></div>
<ul class="divide-y divide-slate-100 text-sm">
@forelse ($reserva->pagos as $pago)
<li class="px-4 py-2.5 flex items-center gap-3"><span class="flex-1"><span class="block font-medium">Bs {{ number_format($pago->monto, 0) }} · <span class="capitalize">{{ $pago->forma_pago }}</span></span><span class="block text-xs text-slate-500">{{ $pago->fecha_pago?->format('d/m/Y H:i') }} {{ $pago->detalle ? '· ' . $pago->detalle : '' }}</span></span><a href="{{ route('pagos.comprobante', $pago) }}" class="text-[13px] text-[#064E3B] hover:underline">Comprobante</a></li>
@empty
<li class="px-4 py-6 text-center text-slate-400 text-sm">Sin pagos. Registra el primero con “Registrar pago”.</li>
@endforelse
</ul>
</div>
</div>
@endsection
