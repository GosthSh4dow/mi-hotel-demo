@extends('layouts.app')
@section('titulo', 'Nueva habitación · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold">Nueva habitación</h1><p class="text-sm text-slate-500">El precio se muestra en bolivianos (Bs)</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<form method="POST" action="{{ route('habitaciones.guardar') }}" class="space-y-3">
@csrf
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Número *</span><input name="numero" value="{{ old('numero') }}" required placeholder="Ej. 406" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Piso *</span><select name="piso_id" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="">— Elegir —</option>@foreach ($pisos as $piso)<option value="{{ $piso->id }}" @selected(old('piso_id') == $piso->id)>{{ $piso->nombre }}</option>@endforeach</select></label>
</div>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Tipo</span><select name="tipo" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="individual">Individual</option><option value="doble" selected>Doble</option><option value="triple">Triple</option><option value="suite">Suite</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Precio por noche (Bs) *</span><input name="precio" type="number" min="0" step="1" value="{{ old('precio', 180) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<div class="grid sm:grid-cols-3 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Estado</span><select name="estado" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="disponible">Libre</option><option value="limpieza">Limpieza</option><option value="ocupada">Ocupada</option><option value="mantenimiento">Mantención</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Baño / ducha</span><select name="bano" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="privado">Ducha privada</option><option value="compartido">Ducha compartida</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Capacidad</span><input name="capacidad" type="number" min="1" value="{{ old('capacidad', 2) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<div class="flex gap-4 text-[13px] text-slate-600">
<label class="flex items-center gap-1.5"><input type="checkbox" name="tv" value="1" checked class="accent-[#064E3B]">TV</label>
<label class="flex items-center gap-1.5"><input type="checkbox" name="wifi" value="1" checked class="accent-[#064E3B]">WiFi</label>
<label class="flex items-center gap-1.5"><input type="checkbox" name="aire" value="1" checked class="accent-[#064E3B]">Aire</label>
</div>
<label class="block text-[13px]"><span class="text-slate-600">Observaciones</span><textarea name="observaciones" rows="2" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B] resize-none">{{ old('observaciones') }}</textarea></label>
<div class="flex gap-2 pt-1"><a href="{{ route('habitaciones.indice') }}" class="flex-1 text-center border border-slate-200 rounded-lg py-2 text-sm hover:bg-slate-50">Cancelar</a><button class="flex-1 bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Guardar</button></div>
</form>
</div>
@endsection
