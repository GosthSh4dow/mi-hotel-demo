@extends('layouts.app')
@section('titulo', 'Editar huésped · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold">Editar huésped</h1><p class="text-sm text-slate-500">{{ $huesped->nombre_completo }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<form method="POST" action="{{ route('huespedes.actualizar', $huesped) }}" class="space-y-3">
@csrf @method('PUT')
<label class="block text-[13px]"><span class="text-slate-600">Nombres *</span><input name="nombres" value="{{ old('nombres', $huesped->nombres) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Apellido paterno</span><input name="apellido_paterno" value="{{ old('apellido_paterno', $huesped->apellido_paterno) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Apellido materno</span><input name="apellido_materno" value="{{ old('apellido_materno', $huesped->apellido_materno) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Documento (CI) *</span><input name="documento" value="{{ old('documento', $huesped->documento) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Celular</span><input name="celular" value="{{ old('celular', $huesped->celular) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Correo</span><input name="correo" type="email" value="{{ old('correo', $huesped->correo) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Nacimiento</span><input name="fecha_nacimiento" type="date" value="{{ old('fecha_nacimiento', $huesped->fecha_nacimiento?->format('Y-m-d')) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm"></label>
</div>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Nacionalidad</span><input name="nacionalidad" value="{{ old('nacionalidad', $huesped->nacionalidad) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Tipo</span><select name="tipo" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="nuevo" @selected($huesped->tipo === 'nuevo')>Nuevo</option><option value="frecuente" @selected($huesped->tipo === 'frecuente')>Frecuente</option><option value="empresa" @selected($huesped->tipo === 'empresa')>Empresa</option></select></label>
</div>
<label class="block text-[13px]"><span class="text-slate-600">Preferencias</span><textarea name="preferencias" rows="2" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B] resize-none">{{ old('preferencias', $huesped->preferencias) }}</textarea></label>
<div class="flex gap-2 pt-1"><a href="{{ route('huespedes.indice') }}" class="flex-1 text-center border border-slate-200 rounded-lg py-2 text-sm hover:bg-slate-50">Cancelar</a><button class="flex-1 bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Guardar</button></div>
</form>
</div>
@endsection
