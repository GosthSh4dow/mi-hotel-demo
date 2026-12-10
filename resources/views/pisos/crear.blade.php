@extends('layouts.app')
@section('titulo', 'Nuevo piso · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold">Nuevo piso</h1><p class="text-sm text-slate-500">Ej. Piso 6, Planta baja</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<form method="POST" action="{{ route('pisos.guardar') }}" class="space-y-3">
@csrf
<label class="block text-[13px]"><span class="text-slate-600">Nombre *</span><input name="nombre" value="{{ old('nombre') }}" required placeholder="Ej. Piso 6" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Descripción</span><input name="descripcion" value="{{ old('descripcion') }}" placeholder="Ej. Familiares y triples" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<div class="flex gap-2 pt-1"><a href="{{ route('pisos.indice') }}" class="flex-1 text-center border border-slate-200 rounded-lg py-2 text-sm hover:bg-slate-50">Cancelar</a><button class="flex-1 bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Guardar</button></div>
</form>
</div>
@endsection
