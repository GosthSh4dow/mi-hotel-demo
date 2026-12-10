@extends('layouts.app')
@section('titulo', 'Registrar pago · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div><h1 class="text-xl font-semibold">Registrar pago</h1><p class="text-sm text-slate-500">Solo reservas confirmadas o en curso</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<form method="POST" action="{{ route('pagos.guardar') }}" class="space-y-3">
@csrf
<label class="block text-[13px]"><span class="text-slate-600">Reserva *</span><select name="reserva_id" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="">— Elegir —</option>@foreach ($reservas as $reserva)<option value="{{ $reserva->id }}" @selected((string)$elegida === (string)$reserva->id)>{{ $reserva->codigo }} · {{ $reserva->huesped->nombre_completo ?? '' }} · Bs {{ number_format($reserva->total, 0) }} · saldo Bs {{ number_format($reserva->saldo(), 0) }}</option>@endforeach</select></label>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Forma de pago</span><select name="forma_pago" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="efectivo">Efectivo</option><option value="tarjeta">Tarjeta</option><option value="transferencia">Transferencia</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Monto (Bs) *</span><input name="monto" type="number" min="1" step="1" value="{{ old('monto') }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<label class="block text-[13px]"><span class="text-slate-600">Detalle</span><input name="detalle" value="{{ old('detalle') }}" placeholder="Ej. anticipo, saldo total" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<div class="flex gap-2 pt-1"><a href="{{ route('pagos.indice') }}" class="flex-1 text-center border border-slate-200 rounded-lg py-2 text-sm hover:bg-slate-50">Cancelar</a><button class="flex-1 bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Guardar</button></div>
</form>
</div>
@endsection
