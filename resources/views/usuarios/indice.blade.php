@extends('layouts.app')
@section('titulo', 'Usuarios · Mi Hotel')
@section('contenido')
<div class="flex items-center justify-between"><div><h1 class="text-xl font-semibold">Usuarios</h1><p class="text-sm text-slate-500">Solo administradores</p></div><a href="{{ route('usuarios.crear') }}" class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-[#022C22]">Nuevo usuario</a></div>
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[640px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Nombre</th><th class="px-3 py-2.5 font-medium">Usuario</th><th class="px-3 py-2.5 font-medium">Correo</th><th class="px-3 py-2.5 font-medium">Rol</th><th class="px-3 py-2.5 font-medium">Estado</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($usuarios as $usuario)
<tr class="hover:bg-slate-50"><td class="px-4 py-2.5 font-medium">{{ $usuario->nombre_completo }}</td><td class="px-3 py-2.5 text-slate-600">{{ $usuario->usuario }}</td><td class="px-3 py-2.5 text-slate-500">{{ $usuario->correo }}</td><td class="px-3 py-2.5"><span class="text-xs px-2 py-0.5 rounded-full border {{ $usuario->rol === 'administrador' ? 'bg-violet-50 text-violet-700 border-violet-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} capitalize">{{ $usuario->rol }}</span></td><td class="px-3 py-2.5"><span class="text-xs px-2 py-0.5 rounded-full border {{ $usuario->estado === 'activo' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }} capitalize">{{ $usuario->estado }}</span></td>
<td class="px-3 py-2.5 text-right whitespace-nowrap"><a href="{{ route('usuarios.editar', $usuario) }}" class="inline-flex items-center justify-center px-3 py-2.5 min-h-[44px] text-sm text-[#064E3B] font-medium hover:underline">Editar</a></td></tr>
@empty
<tr><td colspan="6" class="px-4 py-8 text-center text-slate-600 text-sm">Sin usuarios.</td></tr>
@endforelse
</tbody>
</table></div>
<div class="px-4 py-3 border-t border-slate-100">{{ $usuarios->links() }}</div>
</div>
@endsection
