@extends('layouts.app')
@section('titulo', 'Editar reserva · Mi Hotel')
@section('contenido')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div><h1 class="text-xl font-semibold">Editar reserva {{ $reserva->codigo }}</h1><p class="text-sm text-slate-500">Actualiza huésped, habitación y fechas</p></div>
<a href="{{ route('reservas.mostrar', $reserva) }}" class="bg-white border border-slate-200 text-slate-700 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-xl hover:border-emerald-300">Volver</a>
</div>

<form method="POST" action="{{ route('reservas.actualizar', $reserva) }}" class="grid lg:grid-cols-[1fr_320px] gap-4 items-start">
@csrf @method('PUT')

<div class="space-y-4">
<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
<div class="flex items-center gap-2.5"><span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold grid place-items-center shrink-0">1</span><div><h2 class="text-sm font-semibold">Huésped</h2><p class="text-xs text-slate-500">Busca por CI, nombre o elige un cliente</p></div></div>
@php $huespedIdActual = (int) old('huesped_id', $reserva->huesped_id); $huespedInicial = $huespedes->firstWhere('id', $huespedIdActual); @endphp
<div id="res-bloque-huesped">
<div id="res-buscador-huesped" class="{{ $huespedInicial ? 'hidden' : '' }}">
<div class="relative">
<i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 z-10"></i>
<input id="res-buscar-cliente" type="search" autocomplete="off" placeholder="Escribe CI o nombre — ej. 1234567 o Isabella" class="w-full pl-9 pr-10 py-2.5 min-h-[44px] border border-slate-200 rounded-xl outline-none">
<button type="button" id="res-limpiar-busqueda" class="hidden absolute right-1.5 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-lg hover:bg-slate-100 z-10" aria-label="Limpiar búsqueda"><i data-lucide="x" class="w-4 h-4 text-slate-500"></i></button>
</div>
<p id="res-aviso-cliente" class="text-xs mt-1 text-slate-500">Escribe al menos 2 caracteres.</p>
<div id="res-resultados-clientes" class="mt-2 space-y-1 max-h-60 overflow-y-auto"></div>
<p class="text-xs text-slate-500 mt-2">¿No aparece? <a href="{{ route('huespedes.crear') }}" target="_blank" class="text-[#064E3B] font-medium hover:underline">Regístralo</a> y vuelve a buscar.</p>
</div>
<div id="res-elegido" class="{{ $huespedInicial ? '' : 'hidden' }} rounded-xl border border-emerald-200 bg-emerald-50 p-3">
<div class="flex items-start justify-between gap-2">
<div>
<p id="res-elegido-nombre" class="font-semibold text-emerald-900">{{ $huespedInicial?->nombre_completo ?? '' }}</p>
<p id="res-elegido-ci" class="text-[12px] text-emerald-800">CI {{ $huespedInicial?->documento ?? '' }}{{ $huespedInicial?->celular ? ' · ' . $huespedInicial->celular : '' }}</p>
</div>
<span id="res-elegido-badge" class="shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold {{ $huespedInicial?->fidelidad_badge ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">{{ $huespedInicial ? ($huespedInicial->nivel_fidelidad === 'vip' ? 'VIP' : ucfirst($huespedInicial->nivel_fidelidad)) : '' }}</span>
</div>
<div class="mt-2 grid grid-cols-3 gap-2 text-[11px]">
<div class="rounded-lg bg-white border border-emerald-100 p-2 text-center"><p class="text-slate-500">Estadías</p><p id="res-elegido-estadias" class="font-semibold text-slate-900">{{ $huespedInicial?->estadias ?? 0 }}</p></div>
<div class="rounded-lg bg-white border border-emerald-100 p-2 text-center"><p class="text-slate-500">Gastado</p><p id="res-elegido-gastado" class="font-semibold text-slate-900">Bs {{ number_format($huespedInicial?->total_gastado ?? 0, 0) }}</p></div>
<div class="rounded-lg bg-white border border-emerald-100 p-2 text-center"><p class="text-slate-500">Última</p><p id="res-elegido-ultima" class="font-semibold text-slate-900">{{ $huespedInicial?->ultima_visita ?? '—' }}</p></div>
</div>
<div class="mt-2 flex items-center justify-between gap-2">
<p id="res-elegido-tipo" class="text-[11px] text-emerald-800 capitalize">{{ $huespedInicial?->tipo ?? '' }}</p>
<button type="button" id="res-quitar-cliente" class="text-xs font-medium text-emerald-700 hover:underline">Elegir otro cliente</button>
</div>
</div>
<input type="hidden" name="huesped_id" id="res-huesped-id" value="{{ $huespedIdActual }}">
<p id="res-error-huesped" class="hidden text-xs font-medium text-red-600">Selecciona un huésped por CI o nombre.</p>
</div>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-5 space-y-4">
<div class="flex items-center gap-2.5"><span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold grid place-items-center shrink-0">2</span><div><h2 class="text-sm font-semibold">Habitación y fechas</h2><p class="text-xs text-slate-500">Solo se muestran habitaciones libres</p></div></div>
<div>
@php $idsSel = old('habitacion_ids', $reserva->detalles->pluck('habitacion_id')->all()); $perHab = old('personas_hab', $reserva->detalles->pluck('personas', 'habitacion_id')->all()); @endphp
<div class="flex items-center justify-between gap-2 mb-1">
<span class="text-[13px] font-medium text-slate-700">Habitaciones * <span class="font-normal text-slate-400">(puedes elegir varias)</span></span>
<span id="res-hab-contador" class="text-[11px] text-slate-500">{{ $habitaciones->count() }} libres</span>
</div>
<div id="res-grid-habitaciones" class="grid sm:grid-cols-2 gap-2.5 max-h-[380px] overflow-y-auto pr-1 p-1">
@foreach ($habitaciones as $habitacion)
<label class="res-hab-card group text-left bg-white rounded-xl border border-slate-200 p-3 hover:border-emerald-400 hover:shadow-md transition-all cursor-pointer has-checked:border-emerald-400 has-checked:bg-emerald-50 has-checked:ring-2 has-checked:ring-emerald-100">
<div class="flex items-start justify-between gap-2"><div><p class="text-[11px] text-slate-400">{{ $habitacion->piso?->nombre }}</p><p class="font-semibold">Hab. {{ $habitacion->numero }}</p></div><input type="checkbox" name="habitacion_ids[]" value="{{ $habitacion->id }}" @checked(in_array($habitacion->id, (array) $idsSel)) data-precio="{{ $habitacion->precio }}" data-numero="{{ $habitacion->numero }}" data-tipo="{{ ucfirst($habitacion->tipo) }}" data-capacidad="{{ $habitacion->capacidad }}" class="res-hab-check w-5 h-5 mt-1 accent-emerald-700"></div>
<p class="text-[11px] text-slate-500 capitalize mt-0.5">{{ $habitacion->tipo }} · hasta {{ $habitacion->capacidad }} {{ $habitacion->capacidad == 1 ? 'persona' : 'personas' }}</p>
<div class="flex flex-wrap gap-1 mt-1.5">
<span class="text-[10px] px-2 py-0.5 rounded-full border {{ $habitacion->bano === 'privado' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-50 text-slate-600 border-slate-200' }}">{{ $habitacion->bano === 'privado' ? 'Ducha privada' : 'Ducha compartida' }}</span>
@if($habitacion->tv)<span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-slate-600">TV</span>@endif
@if($habitacion->wifi)<span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-slate-600">WiFi</span>@endif
@if($habitacion->aire)<span class="text-[10px] px-2 py-0.5 rounded-full bg-slate-50 border border-slate-200 text-slate-600">Aire</span>@endif
</div>
<p class="text-sm font-semibold text-[#064E3B] mt-2">Bs {{ number_format($habitacion->precio, 0) }}<span class="text-[11px] font-normal text-slate-400">/noche</span></p>
<span class="mt-2 flex items-center gap-2 text-[12px] text-slate-600"><span>Personas</span><input type="number" name="personas_hab[{{ $habitacion->id }}]" value="{{ $perHab[$habitacion->id] ?? 1 }}" min="1" max="{{ $habitacion->capacidad }}" class="res-hab-personas w-20 border border-slate-200 rounded-lg px-2 py-1.5" aria-label="Personas en habitación {{ $habitacion->numero }}"></span>
</label>
@endforeach
</div>
<p id="res-error-habitacion" class="hidden text-xs font-medium text-red-600 mt-1.5">Selecciona al menos una habitación.</p>
@if ($habitaciones->isEmpty())
<p class="text-[13px] rounded-xl bg-amber-50 border border-amber-200 text-amber-800 p-3">No hay habitaciones libres en este momento. Revisa las que están en limpieza o mantenimiento en <a href="{{ route('habitaciones.indice') }}" class="font-medium underline">Habitaciones</a>.</p>
@endif
</div>
<div id="res-fechas-bloque" class="rounded-xl border border-slate-200 bg-slate-50 p-3">
<div class="flex items-center justify-between gap-2">
<div class="flex items-center gap-2 text-[13px]">
<i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
<span class="text-slate-600">Estadía</span>
<span id="res-fechas-texto" class="font-medium text-slate-900">Sin fechas</span>
</div>
<button type="button" onclick="resAbrirFechas()" class="text-xs font-medium text-emerald-700 hover:underline">Elegir fechas</button>
</div>
<p id="res-fechas-detalle" class="text-[11px] text-slate-500 mt-1"></p>
</div>
<input type="hidden" name="fecha_ingreso" id="res-ingreso" value="{{ old('fecha_ingreso', $reserva->fecha_ingreso->format('Y-m-d')) }}">
<input type="hidden" name="fecha_salida" id="res-salida" value="{{ old('fecha_salida', $reserva->fecha_salida->format('Y-m-d')) }}">
<input type="hidden" name="personas" id="res-personas" value="{{ old('personas', $reserva->personas) }}">
<div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
<div class="flex items-center gap-2 text-[13px]">
<i data-lucide="clock" class="w-4 h-4 text-slate-500"></i>
<span class="text-slate-600">Horario</span>
<span id="res-horario-resumen" class="font-medium text-slate-900"> {{ old('hora_ingreso', $reserva->hora_ingreso ?? '15:00') }} → {{ old('hora_salida', $reserva->hora_salida ?? '12:00') }}</span>
</div>
<button type="button" onclick="resAbrirHorario()" class="text-xs font-medium text-emerald-700 hover:underline">Cambiar</button>
</div>
<input type="hidden" name="hora_ingreso" id="res-hora-ingreso" value="{{ old('hora_ingreso', $reserva->hora_ingreso ?? '15:00') }}">
<input type="hidden" name="hora_salida" id="res-hora-salida" value="{{ old('hora_salida', $reserva->hora_salida ?? '12:00') }}">
<label class="block text-[13px]"><span class="text-slate-600">Otros (opcional)</span><textarea name="otros" rows="2" maxlength="255" placeholder="Ej. cuna extra, llega tarde, factura a nombre de…" class="mt-1 w-full">{{ old('otros', $reserva->otros) }}</textarea></label>
</div>
</div>

<aside class="bg-white rounded-xl border border-slate-200 p-5 space-y-3 lg:sticky lg:top-4">
<h2 class="text-sm font-semibold">Resumen de la reserva</h2>
<div class="rounded-xl bg-gradient-to-br from-emerald-50 to-slate-50 border border-emerald-100 p-3 text-[13px] space-y-2" aria-live="polite">
<div class="flex justify-between gap-3"><span class="text-slate-500">Habitación</span><span id="res-resumen-habitacion" class="font-medium text-right">—</span></div>
<div class="flex justify-between"><span class="text-slate-500">Noches</span><span id="res-resumen-noches" class="font-medium">—</span></div>
<div class="flex justify-between"><span class="text-slate-500">Precio por noche</span><span id="res-resumen-precio" class="font-medium">Bs 0</span></div>
<div class="flex justify-between"><span class="text-slate-500">Personas</span><span id="res-resumen-personas" class="font-medium">{{ old('personas', $reserva->personas) }}</span></div>
<div class="flex items-end justify-between border-t border-emerald-100 pt-2"><span class="font-medium text-slate-700">Total</span><span id="res-resumen-total" class="text-xl font-semibold text-[#064E3B]">Bs 0</span></div>
</div>
<p id="res-aviso-capacidad" class="hidden text-[12px] font-medium text-red-600">La cantidad de personas supera la capacidad de la habitación.</p>
<p class="text-[12px] text-slate-500">El total se calcula automáticamente: noches × precio.</p>
<button id="res-guardar" class="w-full bg-[#064E3B] text-white rounded-xl py-3 min-h-[48px] text-sm font-semibold" @disabled($habitaciones->isEmpty())>Actualizar reserva</button>
<a href="{{ route('reservas.mostrar', $reserva) }}" class="block w-full text-center border border-slate-200 rounded-xl py-3 min-h-[48px] text-sm hover:bg-slate-50">Cancelar</a>
</aside>
</form>

<div id="res-fondo-fechas" class="fixed inset-0 z-40 bg-slate-900/50 hidden" onclick="resCerrarFechas()"></div>
<div id="res-modal-fechas" class="fixed inset-0 z-50 hidden place-items-center p-4" style="display:none" role="dialog" aria-modal="true" aria-label="Fechas y personas">
<div class="bg-white rounded-2xl border border-slate-200 p-5 w-full max-w-md shadow-xl space-y-4">
<div class="flex items-center justify-between gap-2">
<div class="flex items-center gap-2"><span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold grid place-items-center">2</span><h3 class="text-sm font-semibold">Fechas y personas</h3></div>
<button type="button" onclick="resCerrarFechas()" class="w-8 h-8 grid place-items-center rounded-lg hover:bg-slate-100" aria-label="Cerrar"><i data-lucide="x" class="w-4 h-4"></i></button>
</div>
<p class="text-xs text-slate-500">Elige la estadía. Al guardar se actualizará el resumen.</p>
<div class="grid sm:grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Llegada *</span><input id="res-ingreso-modal" type="date" value="{{ old('fecha_ingreso', $reserva->fecha_ingreso->format('Y-m-d')) }}" min="{{ today()->toDateString() }}" class="mt-1 w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm"></label>
<label class="block text-[13px]"><span class="text-slate-600">Salida *</span><input id="res-salida-modal" type="date" value="{{ old('fecha_salida', $reserva->fecha_salida->format('Y-m-d')) }}" class="mt-1 w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm"></label>
</div>
<div class="flex flex-wrap items-center gap-1.5 text-[12px]">
<span class="text-slate-500">Atajos:</span>
<button type="button" data-noches="1" class="res-atajo-fechas px-3 py-1.5 rounded-full border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50">1 noche</button>
<button type="button" data-noches="2" class="res-atajo-fechas px-3 py-1.5 rounded-full border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50">2 noches</button>
<button type="button" data-noches="3" class="res-atajo-fechas px-3 py-1.5 rounded-full border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50">3 noches</button>
</div>
<p class="text-[12px] text-slate-500">Las personas se definen por habitación, en cada tarjeta.</p>
<p id="res-fechas-error" class="hidden text-xs font-medium text-red-600">Revisa las fechas.</p>
<div class="flex gap-2">
<button type="button" onclick="resCerrarFechas()" class="flex-1 border border-slate-200 rounded-xl py-2.5 text-sm hover:bg-slate-50">Cancelar</button>
<button type="button" onclick="resGuardarFechas()" class="flex-1 bg-[#064E3B] text-white rounded-xl py-2.5 text-sm font-medium">Guardar fechas</button>
</div>
</div>
</div>

<div id="res-fondo-horario" class="fixed inset-0 z-40 bg-slate-900/50 hidden" onclick="resCerrarHorario()"></div>
<div id="res-modal-horario" class="fixed inset-0 z-50 hidden place-items-center p-4" style="display:none" role="dialog" aria-modal="true" aria-label="Horario de llegada y salida">
<div class="bg-white rounded-2xl border border-slate-200 p-5 w-full max-w-sm shadow-xl space-y-4">
<div class="flex items-center justify-between gap-2">
<div class="flex items-center gap-2"><span class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold grid place-items-center">3</span><h3 class="text-sm font-semibold">Horario de llegada y salida</h3></div>
<button type="button" onclick="resCerrarHorario()" class="w-8 h-8 grid place-items-center rounded-lg hover:bg-slate-100" aria-label="Cerrar"><i data-lucide="x" class="w-4 h-4"></i></button>
</div>
<p class="text-xs text-slate-500">Define la hora estimada. Se guardará con la reserva y no alarga la página.</p>
<div class="grid grid-cols-2 gap-3">
<label class="block text-[13px]"><span class="text-slate-600">Hora llegada</span><input id="res-hora-ingreso-modal" type="time" value="15:00" class="mt-1 w-full"></label>
<label class="block text-[13px]"><span class="text-slate-600">Hora salida</span><input id="res-hora-salida-modal" type="time" value="12:00" class="mt-1 w-full"></label>
</div>
<div class="flex gap-2">
<button type="button" onclick="resCerrarHorario()" class="flex-1 border border-slate-200 rounded-xl py-2.5 text-sm hover:bg-slate-50">Cancelar</button>
<button type="button" onclick="resGuardarHorario()" class="flex-1 bg-[#064E3B] text-white rounded-xl py-2.5 text-sm font-medium">Guardar horario</button>
</div>
</div>
</div>

<script>
const resIngreso = document.getElementById('res-ingreso');
const resSalida = document.getElementById('res-salida');
const resPersonas = document.getElementById('res-personas');
const resGuardar = document.getElementById('res-guardar');
const resAviso = document.getElementById('res-aviso-capacidad');
function resChecks(){ return Array.from(document.querySelectorAll('.res-hab-check')); }
function resFecha(fecha) {
  const partes = fecha.split('-');
  return new Date(partes[0], partes[1] - 1, partes[2]);
}
function resFormatoFecha(fecha) {
  return fecha.getFullYear() + '-' + String(fecha.getMonth() + 1).padStart(2, '0') + '-' + String(fecha.getDate()).padStart(2, '0');
}
function resHoy(){ return resFormatoFecha(new Date()); }
function resNoches() {
  if (!resIngreso.value || !resSalida.value) return 0;
  return Math.round((resFecha(resSalida.value) - resFecha(resIngreso.value)) / 86400000);
}
function resSeleccionadas(){
  return resChecks().filter(c => c.checked).map(c => ({
    id: c.value,
    precio: parseFloat(c.dataset.precio) || 0,
    numero: c.dataset.numero,
    tipo: c.dataset.tipo,
    capacidad: parseInt(c.dataset.capacidad) || 0,
    personas: parseInt(document.querySelector(`input[name="personas_hab[${c.value}]"]`)?.value) || 1,
  }));
}
function resResumen() {
  const sels = resSeleccionadas();
  const noches = Math.max(0, resNoches());
  const precioNoche = sels.reduce((a, s) => a + s.precio, 0);
  const personas = sels.reduce((a, s) => a + s.personas, 0);
  const total = noches * precioNoche;
  document.getElementById('res-resumen-habitacion').textContent = sels.length ? sels.map(s => 'Hab. ' + s.numero).join(', ') : '—';
  document.getElementById('res-resumen-noches').textContent = noches > 0 ? noches + (noches === 1 ? ' noche' : ' noches') : '—';
  document.getElementById('res-resumen-precio').textContent = 'Bs ' + precioNoche.toLocaleString('es-BO') + '/noche';
  document.getElementById('res-resumen-personas').textContent = personas;
  document.getElementById('res-personas').value = personas || 1;
  document.getElementById('res-resumen-total').textContent = 'Bs ' + total.toLocaleString('es-BO');
  const excede = sels.find(s => s.personas > s.capacidad);
  resAviso.classList.toggle('hidden', !excede);
  if (excede) resAviso.textContent = 'La Hab. ' + excede.numero + ' admite ' + excede.capacidad + ' persona(s).';
  document.getElementById('res-hab-contador').textContent = sels.length ? sels.length + ' seleccionada(s)' : document.querySelectorAll('.res-hab-card').length + ' libres';
  let fechasOk = noches >= 1 && noches <= 30 && resIngreso.value >= resHoy();
  resGuardar.disabled = sels.length === 0 || !fechasOk || !!excede;
}
function resAjustarSalida() {
  if (!resIngreso.value) return;
  if (resIngreso.value < resHoy()) resIngreso.value = resHoy();
  const minima = resFecha(resIngreso.value);
  minima.setDate(minima.getDate() + 1);
  const texto = resFormatoFecha(minima);
  resSalida.min = texto;
  if (!resSalida.value || resSalida.value < texto) resSalida.value = texto;
  resResumen();
}
resChecks().forEach(c => c.addEventListener('change', () => {
  document.getElementById('res-error-habitacion').classList.add('hidden');
  resResumen();
}));
document.querySelectorAll('.res-hab-personas').forEach(i => i.addEventListener('input', resResumen));
resIngreso.addEventListener('change', resAjustarSalida);
resSalida.addEventListener('change', resResumen);
function resAbrirHorario(){
  const hIng = document.getElementById('res-hora-ingreso').value || '15:00';
  const hSal = document.getElementById('res-hora-salida').value || '12:00';
  document.getElementById('res-hora-ingreso-modal').value = hIng;
  document.getElementById('res-hora-salida-modal').value = hSal;
  document.getElementById('res-fondo-horario').classList.remove('hidden');
  const modal = document.getElementById('res-modal-horario');
  modal.classList.remove('hidden');
  modal.style.display = 'grid';
  setTimeout(()=>document.getElementById('res-hora-ingreso-modal').focus(),100);
  if(window.lucide) lucide.createIcons();
}
function resCerrarHorario(){
  document.getElementById('res-fondo-horario').classList.add('hidden');
  const modal = document.getElementById('res-modal-horario');
  modal.classList.add('hidden');
  modal.style.display = 'none';
}
function resGuardarHorario(){
  const hIng = document.getElementById('res-hora-ingreso-modal').value || '15:00';
  const hSal = document.getElementById('res-hora-salida-modal').value || '12:00';
  document.getElementById('res-hora-ingreso').value = hIng;
  document.getElementById('res-hora-salida').value = hSal;
  document.getElementById('res-horario-resumen').textContent = hIng + ' → ' + hSal;
  resActualizarFechasTexto();
  resResumen();
  resCerrarHorario();
}
function resAbrirFechas(){
  document.getElementById('res-ingreso-modal').value = document.getElementById('res-ingreso').value;
  document.getElementById('res-salida-modal').value = document.getElementById('res-salida').value;
  const ingModal = document.getElementById('res-ingreso-modal');
  ingModal.min = resHoy();
  const minima = resFecha(ingModal.value || resHoy());
  minima.setDate(minima.getDate()+1);
  document.getElementById('res-salida-modal').min = resFormatoFecha(minima);
  document.getElementById('res-fondo-fechas').classList.remove('hidden');
  const modal = document.getElementById('res-modal-fechas');
  modal.classList.remove('hidden');
  modal.style.display = 'grid';
  setTimeout(()=>document.getElementById('res-ingreso-modal').focus(),100);
  if(window.lucide) lucide.createIcons();
}
function resCerrarFechas(){
  document.getElementById('res-fondo-fechas').classList.add('hidden');
  const modal = document.getElementById('res-modal-fechas');
  modal.classList.add('hidden');
  modal.style.display = 'none';
}
function resGuardarFechas(){
  const ingM = document.getElementById('res-ingreso-modal').value;
  const salM = document.getElementById('res-salida-modal').value;
  const err = document.getElementById('res-fechas-error');
  if(!ingM || ingM < resHoy()){
    err.textContent = 'La llegada no puede ser una fecha pasada.';
    err.classList.remove('hidden');
    return;
  }
  if(!salM || salM <= ingM){
    err.textContent = 'La salida debe ser posterior a la llegada.';
    err.classList.remove('hidden');
    return;
  }
  if(Math.round((resFecha(salM)-resFecha(ingM))/86400000) > 30){
    err.textContent = 'La estadía no puede pasar de 30 noches.';
    err.classList.remove('hidden');
    return;
  }
  err.classList.add('hidden');
  document.getElementById('res-ingreso').value = ingM;
  document.getElementById('res-salida').value = salM;
  resActualizarFechasTexto();
  resResumen();
  resCerrarFechas();
}
function resActualizarFechasTexto(){
  const ing = document.getElementById('res-ingreso').value;
  const sal = document.getElementById('res-salida').value;
  const per = document.getElementById('res-personas').value;
  if(!ing || !sal){ document.getElementById('res-fechas-texto').textContent = 'Sin fechas'; document.getElementById('res-fechas-detalle').textContent=''; return; }
  const noches = Math.max(0, Math.round((resFecha(sal)-resFecha(ing))/86400000));
  const fIng = new Date(ing+'T00:00:00').toLocaleDateString('es-BO');
  const fSal = new Date(sal+'T00:00:00').toLocaleDateString('es-BO');
  document.getElementById('res-fechas-texto').textContent = fIng + ' → ' + fSal + ' · ' + noches + (noches===1?' noche':' noches');
  document.getElementById('res-fechas-detalle').textContent = per + (per==1?' persona':' personas') + ' · ' + document.getElementById('res-hora-ingreso').value + ' → ' + document.getElementById('res-hora-salida').value;
}
document.querySelectorAll('.res-atajo-fechas').forEach(boton => boton.addEventListener('click', () => {
  const ingModal = document.getElementById('res-ingreso-modal');
  const salModal = document.getElementById('res-salida-modal');
  if (!ingModal.value) return;
  const salida = resFecha(ingModal.value);
  salida.setDate(salida.getDate() + parseInt(boton.dataset.noches));
  salModal.value = resFormatoFecha(salida);
}));
document.getElementById('res-ingreso-modal')?.addEventListener('change', ()=>{
  const ing = document.getElementById('res-ingreso-modal').value;
  const sal = document.getElementById('res-salida-modal');
  if(!ing) return;
  const minima = resFecha(ing);
  minima.setDate(minima.getDate()+1);
  const texto = resFormatoFecha(minima);
  sal.min = texto;
  if(!sal.value || sal.value < texto) sal.value = texto;
});
let resTimer = null;
const resBuscarCliente = document.getElementById('res-buscar-cliente');
const resResultadosClientes = document.getElementById('res-resultados-clientes');
const resAvisoCliente = document.getElementById('res-aviso-cliente');
const resLimpiarBusqueda = document.getElementById('res-limpiar-busqueda');
const resBuscadorHuesped = document.getElementById('res-buscador-huesped');
const resElegido = document.getElementById('res-elegido');
const resHuespedId = document.getElementById('res-huesped-id');
const resErrorHuesped = document.getElementById('res-error-huesped');
function resSeleccionarCliente(huesped) {
  const nombre = [huesped.nombres, huesped.apellido_paterno, huesped.apellido_materno].filter(Boolean).join(' ');
  resHuespedId.value = huesped.id;
  document.getElementById('res-elegido-nombre').textContent = nombre;
  document.getElementById('res-elegido-ci').textContent = 'CI ' + huesped.documento + (huesped.celular ? ' · ' + huesped.celular : '');
  document.getElementById('res-elegido-tipo').textContent = huesped.tipo;
  const badge = document.getElementById('res-elegido-badge');
  badge.textContent = huesped.nivel_fidelidad === 'vip' ? 'VIP' : huesped.nivel_fidelidad.charAt(0).toUpperCase() + huesped.nivel_fidelidad.slice(1);
  badge.className = 'shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold ' + huesped.fidelidad_badge;
  document.getElementById('res-elegido-estadias').textContent = huesped.estadias;
  document.getElementById('res-elegido-gastado').textContent = 'Bs ' + Number(huesped.total_gastado).toLocaleString('es-BO');
  document.getElementById('res-elegido-ultima').textContent = huesped.ultima_visita || '—';
  resElegido.classList.remove('hidden');
  resBuscadorHuesped.classList.add('hidden');
  resErrorHuesped.classList.add('hidden');
  resResultadosClientes.innerHTML = '';
  lucide.createIcons();
}
function resQuitarCliente() {
  resHuespedId.value = '';
  resElegido.classList.add('hidden');
  resBuscadorHuesped.classList.remove('hidden');
  resBuscarCliente.value = '';
  resResultadosClientes.innerHTML = '';
  resAvisoCliente.textContent = 'Escribe al menos 2 caracteres.';
  resAvisoCliente.className = 'text-xs mt-1 text-slate-500';
  resLimpiarBusqueda.classList.add('hidden');
  resBuscarCliente.focus();
}
document.getElementById('res-quitar-cliente')?.addEventListener('click', resQuitarCliente);
resBuscarCliente?.addEventListener('input', e => {
  const texto = e.target.value.trim();
  resLimpiarBusqueda.classList.toggle('hidden', !texto);
  clearTimeout(resTimer);
  if (texto.length < 2) {
    resResultadosClientes.innerHTML = '';
    resAvisoCliente.textContent = 'Escribe al menos 2 caracteres.';
    resAvisoCliente.className = 'text-xs mt-1 text-slate-500';
    return;
  }
  resTimer = setTimeout(() => {
    fetch('{{ route('huespedes.buscar') }}?q=' + encodeURIComponent(texto))
      .then(r => r.json())
      .then(d => {
        resResultadosClientes.innerHTML = '';
        if (!d.resultados.length) {
          resAvisoCliente.textContent = 'Sin coincidencias por CI o nombre. Prueba otro término.';
          resAvisoCliente.className = 'text-xs mt-1 text-amber-700';
          const p = document.createElement('p');
          p.className = 'text-xs text-slate-500 mt-1';
          p.textContent = '¿No aparece? Regístralo y vuelve a buscar.';
          resResultadosClientes.appendChild(p);
          return;
        }
        resAvisoCliente.textContent = d.resultados.length + ' coincidencia(s) — el CI exacto aparece primero.';
        resAvisoCliente.className = 'text-xs mt-1 text-slate-500';
        d.resultados.forEach(huesped => {
          const boton = document.createElement('button');
          boton.type = 'button';
          boton.className = 'w-full text-left rounded-xl border border-slate-200 px-3 py-2.5 hover:border-emerald-400 hover:bg-emerald-50/40 text-left flex items-start justify-between gap-2';
          const izq = document.createElement('div');
          const nombre = document.createElement('span');
          nombre.className = 'block text-[13px] font-medium text-slate-900';
          nombre.textContent = [huesped.nombres, huesped.apellido_paterno, huesped.apellido_materno].filter(Boolean).join(' ');
          const ci = document.createElement('span');
          ci.className = 'block text-[11px] text-slate-500';
          ci.textContent = 'CI ' + huesped.documento + (huesped.celular ? ' · ' + huesped.celular : '') + ' · ' + huesped.tipo;
          const fid = document.createElement('span');
          fid.className = 'block text-[11px] text-slate-500';
          fid.textContent = huesped.nivel_fidelidad.toUpperCase() + ' · ' + huesped.estadias + ' estadías · Bs ' + Number(huesped.total_gastado).toLocaleString('es-BO');
          izq.append(nombre, ci, fid);
          const badge = document.createElement('span');
          badge.className = 'shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold ' + huesped.fidelidad_badge;
          badge.textContent = huesped.nivel_fidelidad === 'vip' ? 'VIP' : huesped.nivel_fidelidad.charAt(0).toUpperCase() + huesped.nivel_fidelidad.slice(1);
          boton.append(izq, badge);
          boton.addEventListener('click', () => resSeleccionarCliente(huesped));
          resResultadosClientes.appendChild(boton);
        });
        lucide.createIcons();
      });
  }, 300);
});
resLimpiarBusqueda?.addEventListener('click', resQuitarCliente);
document.querySelector('form').addEventListener('submit', e => {
  let valido = true;
  if (!resHuespedId.value) {
    e.preventDefault();
    resErrorHuesped.classList.remove('hidden');
    resBuscadorHuesped.classList.remove('hidden');
    resElegido.classList.add('hidden');
    resBuscarCliente.focus();
    resAvisoCliente.textContent = 'Selecciona un huésped por CI o nombre.';
    resAvisoCliente.className = 'text-xs mt-1 font-medium text-red-600';
    valido = false;
  }
  if (resChecks().filter(c => c.checked).length === 0) {
    e.preventDefault();
    document.getElementById('res-error-habitacion').classList.remove('hidden');
    valido = false;
  }
});
document.getElementById('res-horario-resumen').textContent = (document.getElementById('res-hora-ingreso').value || '15:00') + ' → ' + (document.getElementById('res-hora-salida').value || '12:00');
resActualizarFechasTexto();
document.addEventListener('keydown', e => { if(e.key==='Escape'){ const mh=document.getElementById('res-modal-horario'); if(mh && !mh.classList.contains('hidden')) resCerrarHorario(); const mf=document.getElementById('res-modal-fechas'); if(mf && !mf.classList.contains('hidden')) resCerrarFechas(); }});
resAjustarSalida();
</script>
@endsection
