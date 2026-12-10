@extends('layouts.app')
@section('titulo', 'Respaldos · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Copias de seguridad</h1><p class="text-sm text-slate-500">Motor: {{ $driver }} · Base: {{ $db }}</p></div>
<div class="flex gap-2">
<form method="POST" action="{{ route('respaldos.crear') }}">@csrf<button class="bg-[#064E3B] text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl">Crear respaldo ahora</button></form>
<a href="{{ route('respaldos.descarga') }}" class="bg-white border border-slate-200 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl hover:border-emerald-300">Descarga directa</a>
</div>
</div>

<div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-[13px] text-amber-800">Restaurar reemplaza los datos actuales por el contenido del archivo. Crea un respaldo antes de restaurar. Solo archivos <span class="font-mono">.sql</span> generados por este módulo (máx. 50 MB).</div>

<div class="bg-white rounded-xl border border-slate-200 p-5">
<h2 class="text-sm font-semibold mb-3">Restaurar desde archivo</h2>
<form method="POST" action="{{ route('respaldos.restaurar') }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2" onsubmit="return confirm('¿Restaurar? Se reemplazarán los datos actuales.');">
@csrf
<label class="sr-only" for="sql">Archivo SQL</label>
<input id="sql" type="file" name="sql" accept=".sql" required class="text-sm">
<button class="bg-red-600 text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl">Restaurar</button>
</form>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Historial ({{ $archivos->count() }})</h2></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[640px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Archivo</th><th class="px-3 py-2.5 font-medium">Fecha</th><th class="px-3 py-2.5 font-medium">Tamaño</th><th class="px-3 py-2.5"></th></tr></thead>
<tbody class="divide-y divide-slate-100">
@forelse ($archivos as $a)
<tr><td class="px-4 py-2.5 font-mono text-xs">{{ $a['nombre'] }}</td><td class="px-3 py-2.5 text-slate-500">{{ $a['fecha'] }}</td><td class="px-3 py-2.5 text-slate-500">{{ number_format($a['tamano']/1024, 1) }} KB</td>
<td class="px-3 py-2.5 text-right whitespace-nowrap"><a href="{{ route('respaldos.descargar', $a['nombre']) }}" class="text-[#064E3B] font-medium hover:underline mr-3">Descargar</a><span class="text-xs text-slate-400">Eliminar desactivado en demo</span></td></tr>
@empty
<tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Sin respaldos. Crea el primero con “Crear respaldo ahora”.</td></tr>
@endforelse
</tbody>
</table></div>
</div>
@endsection
