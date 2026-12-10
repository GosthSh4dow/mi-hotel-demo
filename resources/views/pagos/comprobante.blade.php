@extends('layouts.app')
@section('titulo', 'Comprobante · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div class="flex items-center justify-between">
<div><h1 class="text-xl font-semibold">Comprobante de pago</h1><p class="text-sm text-slate-500">Pago #{{ $pago->id }} · {{ $pago->fecha_pago?->format('d/m/Y H:i') }}</p></div>
<div class="flex gap-2">
<button onclick="window.print()" class="border border-slate-200 text-sm px-4 py-2 rounded-lg hover:bg-slate-50">Imprimir</button>
<a href="{{ route('pagos.pdf', $pago) }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Descargar PDF</a>
</div>
</div>
<div class="bg-white rounded-xl border border-slate-200 p-6 max-w-xl space-y-2 text-sm">
<div class="border-b border-slate-100 pb-3 mb-1"><p class="font-semibold text-lg">Mi Hotel · Demo</p><p class="text-xs text-slate-500">Comprobante de pago · {{ $pago->reserva->codigo ?? '' }}</p></div>
<div class="flex justify-between"><span class="text-slate-500">Huésped</span><span class="font-medium">{{ $pago->reserva->huesped->nombre_completo ?? '—' }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Documento</span><span>{{ $pago->reserva->huesped->documento ?? '—' }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Habitación</span><span>Hab. {{ $pago->reserva->habitacion->numero ?? '—' }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Estancia</span><span>{{ $pago->reserva->fecha_ingreso->format('d/m/Y') }} → {{ $pago->reserva->fecha_salida->format('d/m/Y') }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Forma de pago</span><span class="capitalize">{{ $pago->forma_pago }}</span></div>
@if ($pago->detalle)<div class="flex justify-between"><span class="text-slate-500">Detalle</span><span>{{ $pago->detalle }}</span></div>@endif
<div class="flex justify-between border-t border-slate-100 pt-3"><span class="text-slate-500">Monto pagado</span><span class="font-semibold text-[#064E3B] text-xl">Bs {{ number_format($pago->monto, 0) }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Total reserva</span><span>Bs {{ number_format($pago->reserva->total, 0) }}</span></div>
<div class="flex justify-between"><span class="text-slate-500">Saldo restante</span><span class="font-semibold">Bs {{ number_format($pago->reserva->saldo(), 0) }}</span></div>
</div>
@endsection
