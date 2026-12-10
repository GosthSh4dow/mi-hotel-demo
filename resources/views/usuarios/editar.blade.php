@extends('layouts.app')
@section('titulo', 'Editar usuario · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold">Editar usuario</h1><p class="text-sm text-slate-500">{{ $usuario->nombre_completo }}</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5 max-w-xl">
<form method="POST" action="{{ route('usuarios.actualizar', $usuario) }}" class="space-y-3">
@csrf @method('PUT')
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Nombre *</span><input name="nombre" value="{{ old('nombre', $usuario->nombre) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Apellido</span><input name="apellido" value="{{ old('apellido', $usuario->apellido) }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<label class="block text-[13px]"><span class="text-slate-600">Correo *</span><input name="correo" type="email" value="{{ old('correo', $usuario->correo) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Usuario *</span><input name="usuario" value="{{ old('usuario', $usuario->usuario) }}" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Clave (vacío = no cambia)</span><input name="clave" type="password" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-[#064E3B]"></label>
</div>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Rol</span><select name="rol" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="recepcion" @selected($usuario->rol === 'recepcion')>Recepción</option><option value="administrador" @selected($usuario->rol === 'administrador')>Administrador</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Estado</span><select name="estado" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2 text-sm bg-white"><option value="activo" @selected($usuario->estado === 'activo')>Activo</option><option value="inactivo" @selected($usuario->estado === 'inactivo')>Inactivo</option></select></label>
</div>
<div class="flex gap-2 pt-1"><a href="{{ route('usuarios.indice') }}" class="flex-1 text-center border border-slate-200 rounded-lg py-2 text-sm hover:bg-slate-50">Cancelar</a><button class="flex-1 bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Guardar</button></div>
</form>
</div>
@endsection
