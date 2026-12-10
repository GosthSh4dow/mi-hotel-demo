@extends('layouts.app')
@section('titulo', 'Check-in · Mi Hotel')
@section('contenido')
<div><h1 class="text-xl font-semibold">Check-in</h1><p class="text-sm text-slate-500">Elige una habitación libre, registra al cliente y confirma la llegada</p></div>
<div class="bg-white rounded-xl border border-slate-200 p-5">
<form method="GET" action="{{ route('reservas.ocupar') }}" class="grid sm:grid-cols-[170px_1fr_auto] gap-3 sm:items-end">
<div>
<span class="block text-[13px] text-slate-600 mb-1">Personas</span>
<div class="inline-flex items-center rounded-xl border border-slate-200 bg-white p-1">
<button type="button" onclick="ciPaso(-1)" aria-label="Quitar una persona" class="w-10 h-10 rounded-lg hover:bg-slate-100 grid place-items-center"><i data-lucide="minus" class="w-4 h-4"></i></button>
<input type="hidden" name="personas" id="ci-personas" value="{{ $personas }}">
<span id="ci-personas-texto" class="w-9 text-center font-semibold text-slate-900" aria-live="polite">{{ $personas }}</span>
<button type="button" onclick="ciPaso(1)" aria-label="Agregar una persona" class="w-10 h-10 rounded-lg hover:bg-slate-100 grid place-items-center"><i data-lucide="plus" class="w-4 h-4"></i></button>
</div>
</div>
<label class="flex items-start gap-2.5 rounded-xl border border-slate-200 p-3 cursor-pointer hover:border-emerald-300 transition-colors">
<input type="checkbox" name="ducha_privada" value="1" @checked($ducha) class="mt-0.5 w-4 h-4">
<span><span class="block text-[13px] font-medium text-slate-800">Baño y ducha privada</span><span class="block text-[11px] text-slate-500">Mostrar solo habitaciones con ducha privada</span></span>
</label>
<button class="bg-emerald-700 text-white text-sm font-medium px-5 py-3 min-h-[48px] rounded-xl whitespace-nowrap"><i data-lucide="search" class="w-4 h-4 inline -mt-0.5 mr-1"></i>Buscar habitaciones</button>
</form>
</div>
@if ($habitaciones->count())
<h2 class="text-sm font-semibold text-slate-800">Recomendadas para {{ $personas }} {{ $personas == 1 ? 'persona' : 'personas' }}{{ $ducha ? ' · con ducha privada' : '' }}</h2>
<p class="text-xs text-slate-500 -mt-2">Toca para seleccionar varias. El check-in crea una sola reserva con todas las elegidas.</p>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
@foreach ($habitaciones as $habitacion)
<div onclick="ocAlternar(this)" onkeydown="if(event.target===this && (event.key==='Enter'||event.key===' ')){event.preventDefault();ocAlternar(this)}" role="checkbox" aria-checked="false" tabindex="0" aria-label="Seleccionar habitación {{ $habitacion->numero }}" data-id="{{ $habitacion->id }}" data-numero="{{ $habitacion->numero }}" data-piso="{{ $habitacion->piso?->nombre }}" data-tipo="{{ ucfirst($habitacion->tipo) }}" data-precio="{{ $habitacion->precio }}" data-capacidad="{{ $habitacion->capacidad }}" class="oc-card group bg-white rounded-xl border border-slate-200 p-4 text-left cursor-pointer hover:border-emerald-400 hover:shadow-lg transition-all">
<div class="flex items-start justify-between gap-2"><div><p class="text-[11px] text-slate-400">{{ $habitacion->piso?->nombre }}</p><p class="font-semibold text-lg">Hab. {{ $habitacion->numero }}</p></div><span class="oc-check w-6 h-6 rounded-full border-2 border-slate-300 grid place-items-center shrink-0"><i data-lucide="check" class="w-4 h-4 text-white hidden"></i></span></div>
<p class="text-[12px] text-slate-500 mt-0.5 capitalize">{{ $habitacion->tipo }} · hasta {{ $habitacion->capacidad }} {{ $habitacion->capacidad == 1 ? 'persona' : 'personas' }}</p>
<div class="flex flex-wrap gap-1 mt-2">
<span class="text-[10px] px-2 py-0.5 rounded-full border border-slate-200 text-slate-600">{{ $habitacion->bano === 'privado' ? 'Ducha privada' : 'Ducha compartida' }}</span>
@if ($habitacion->tv)<span class="text-[10px] px-2 py-0.5 rounded-full border border-slate-200 text-slate-600">TV</span>@endif
@if ($habitacion->wifi)<span class="text-[10px] px-2 py-0.5 rounded-full border border-slate-200 text-slate-600">WiFi</span>@endif
@if ($habitacion->aire)<span class="text-[10px] px-2 py-0.5 rounded-full border border-slate-200 text-slate-600">Aire</span>@endif
</div>
<div class="flex items-end justify-between mt-3"><p class="text-lg font-semibold text-[#064E3B]">Bs {{ number_format($habitacion->precio, 0) }}<span class="text-xs font-normal text-slate-400">/noche</span></p><span class="oc-estado text-[11px] font-medium text-slate-400">Toca para elegir</span></div>
</div>
@endforeach
</div>
@else
<div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-[13px] text-amber-800">No hay habitaciones libres para {{ $personas }} {{ $personas == 1 ? 'persona' : 'personas' }}{{ $ducha ? ' con ducha privada' : '' }}. Prueba sin el filtro de ducha o revisa las que están en limpieza.</div>
@endif
@if ($alternativas->count())
<h2 class="text-sm font-semibold text-slate-500">Otras opciones libres</h2>
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-2">
@foreach ($alternativas as $habitacion)
<div onclick="ocAlternar(this)" onkeydown="if(event.target===this && (event.key==='Enter'||event.key===' ')){event.preventDefault();ocAlternar(this)}" role="checkbox" aria-checked="false" tabindex="0" aria-label="Seleccionar habitación {{ $habitacion->numero }}" data-id="{{ $habitacion->id }}" data-numero="{{ $habitacion->numero }}" data-piso="{{ $habitacion->piso?->nombre }}" data-tipo="{{ ucfirst($habitacion->tipo) }}" data-precio="{{ $habitacion->precio }}" data-capacidad="{{ $habitacion->capacidad }}" class="oc-card group bg-white rounded-xl border border-slate-200 p-3 text-[13px] text-left cursor-pointer hover:border-emerald-400 hover:shadow-md transition-all"><div class="flex items-center justify-between gap-2"><p class="font-semibold">Hab. {{ $habitacion->numero }}</p><span class="oc-check w-5 h-5 rounded-full border-2 border-slate-300 grid place-items-center shrink-0"><i data-lucide="check" class="w-3 h-3 text-white hidden"></i></span></div><p class="text-slate-500 capitalize mt-0.5">{{ $habitacion->tipo }} · {{ $habitacion->bano === 'privado' ? 'Ducha privada' : 'Ducha compartida' }}</p><p class="font-semibold text-[#064E3B] mt-1">Bs {{ number_format($habitacion->precio, 0) }}<span class="text-[11px] font-normal text-slate-400">/noche</span></p><p class="oc-estado text-[11px] text-slate-400">{{ $habitacion->capacidad }} pers. · toca para elegir</p></div>
@endforeach
</div>
@endif

<div id="oc-barra" class="hidden sticky bottom-20 md:bottom-4 z-30 bg-[#064E3B] text-white rounded-2xl shadow-xl px-4 py-3 flex items-center gap-3">
<div class="flex-1 min-w-0"><p id="oc-barra-texto" class="text-sm font-semibold truncate">—</p><p id="oc-barra-total" class="text-xs text-emerald-200">Bs 0</p></div>
<button type="button" onclick="ocContinuar()" class="bg-emerald-500 hover:bg-emerald-400 text-[#022C22] text-sm font-semibold px-5 py-2.5 min-h-[44px] rounded-xl shrink-0">Check-in</button>
</div>

<div id="fondo-ocupar" class="fixed inset-0 z-40 bg-slate-900/50 hidden" onclick="cerrarOcupar()"></div>
<aside id="panel-ocupar" class="fixed top-0 right-0 bottom-0 z-50 w-full max-w-md bg-white shadow-2xl translate-x-full transition-transform duration-200 overflow-y-auto" role="dialog" aria-modal="true" aria-label="Check-in de habitación">
<div class="sticky top-0 bg-[#064E3B] text-white px-5 py-4 flex items-center gap-3">
<span class="w-9 h-9 rounded-lg bg-emerald-500 grid place-items-center shrink-0"><i data-lucide="log-in" class="w-5 h-5"></i></span>
<div class="flex-1 min-w-0"><p id="oc-piso" class="text-xs text-slate-300">—</p><h3 id="oc-titulo" class="font-semibold text-lg leading-tight">Hab. —</h3></div>
<button type="button" onclick="cerrarOcupar()" class="p-2 rounded-lg hover:bg-white/10" aria-label="Cerrar"><i data-lucide="x" class="w-5 h-5"></i></button>
</div>
<form id="form-ocupar" method="POST" action="{{ route('reservas.ocupar.rapida') }}" class="p-5 space-y-4 text-sm">
@csrf
<div id="oc-habs"></div>
<div>
<div class="flex items-center gap-2 mb-2"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold grid place-items-center shrink-0">1</span><p class="font-semibold text-slate-900">Cliente</p></div>
<div class="flex gap-1.5 text-[13px] mb-2">
<button type="button" id="oc-tab-existente" onclick="ocModo('existente')" class="flex-1 rounded-lg px-3 py-2.5 min-h-[44px] border">Buscar registrado</button>
<button type="button" id="oc-tab-nuevo" onclick="ocModo('nuevo')" class="flex-1 rounded-lg px-3 py-2.5 min-h-[44px] border">Registrar nuevo</button>
</div>
<input type="hidden" name="huesped_id" id="oc-huesped-id">
<div id="oc-bloque-existente">
<div id="oc-buscador">
<label class="block text-[13px]"><span class="text-slate-600">Buscar por nombre o CI</span><input id="oc-buscar" autocomplete="off" placeholder="Ej. Isabella o 1234567" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] outline-none focus:border-emerald-700"></label>
<p id="oc-aviso" class="text-xs mt-1 text-slate-500">Escribe para buscar un cliente ya registrado.</p>
<div id="oc-resultados" class="mt-2 space-y-1 max-h-48 overflow-y-auto"></div>
</div>
<div id="oc-elegido" class="hidden mt-2 rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-[13px]">
<div class="flex items-start justify-between gap-2">
<div>
<p id="oc-elegido-nombre" class="font-semibold text-emerald-900"></p>
<p id="oc-elegido-datos" class="text-emerald-800"></p>
</div>
<span id="oc-elegido-fidelidad" class="shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold"></span>
</div>
<button type="button" onclick="ocQuitarCliente()" class="mt-1 text-[12px] underline hover:no-underline">Elegir otro cliente</button>
</div>
</div>
<div id="oc-bloque-nuevo" class="hidden space-y-2">
<label class="block text-[13px]"><span class="text-slate-600">Documento (CI) *</span><input id="oc-documento" name="documento" autocomplete="off" placeholder="Ej. 1234567" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] outline-none focus:border-emerald-700"></label>
<div class="grid sm:grid-cols-2 gap-2">
<label class="block text-[13px]"><span class="text-slate-600">Nombres *</span><input id="oc-nombres" name="nombres" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] outline-none focus:border-emerald-700"></label>
<label class="block text-[13px]"><span class="text-slate-600">Apellido paterno</span><input id="oc-paterno" name="apellido_paterno" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] outline-none focus:border-emerald-700"></label>
</div>
<label class="block text-[13px]"><span class="text-slate-600">Celular</span><input id="oc-celular" name="celular" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] outline-none focus:border-emerald-700"></label>
</div>
</div>
<div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
<div class="flex items-center gap-2 mb-2"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold grid place-items-center shrink-0">2</span><p class="font-semibold text-slate-900">Estancia <span id="oc-habs-nombres" class="font-normal text-slate-500"></span></p></div>
<div id="oc-personas-lista" class="space-y-2"></div>
<div class="grid grid-cols-2 gap-2 mt-2">
<label class="block text-[13px]"><span class="text-slate-600">Noches *</span><input id="oc-noches" name="noches" type="number" min="1" max="30" value="1" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Total est.</span><input id="oc-total" readonly class="mt-1 w-full bg-white border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] font-semibold text-[#064E3B]"></label>
</div>
<div class="grid grid-cols-2 gap-2 mt-2">
<label class="block text-[13px]"><span class="text-slate-600">Hora llegada *</span><input id="oc-llegada" name="hora_ingreso" type="time" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Hora salida *</span><input name="hora_salida" type="time" value="12:00" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
</div>
</div>
<div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
<div class="flex items-center gap-2 mb-2"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold grid place-items-center shrink-0">3</span><p class="font-semibold text-slate-900">Otros</p></div>
<label class="block text-[13px]"><span class="text-slate-600">Observaciones (opcional)</span><textarea name="otros" rows="2" maxlength="255" placeholder="Ej. cuna extra, llega tarde, factura a nombre de…" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></textarea></label>
</div>
<div class="rounded-xl bg-slate-50 border border-slate-200 p-3">
<div class="flex items-center justify-between gap-2 mb-2">
<div class="flex items-center gap-2"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold grid place-items-center shrink-0">4</span><p class="font-semibold text-slate-900">Pago</p></div>
<label class="flex items-center gap-2 text-[13px] text-slate-600 cursor-pointer"><input id="oc-cobrar" name="cobrar" type="checkbox" value="1" checked class="w-4 h-4">Cobrar ahora</label>
</div>
<div id="oc-caja-pago" class="grid grid-cols-2 gap-2 mt-2">
<label class="block text-[13px]"><span class="text-slate-600">Forma</span><select id="oc-forma" name="forma_pago" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] bg-white"><option value="efectivo">Efectivo</option><option value="transferencia">Transferencia QR</option></select></label>
<label class="block text-[13px]"><span class="text-slate-600">Monto (Bs)</span><input id="oc-pago" name="pago_monto" type="number" min="0" step="1" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
</div>
<div id="oc-caja-qr" class="hidden mt-2 rounded-lg bg-white border border-slate-200 p-3 text-[13px]">
<p class="font-semibold">Pago por transferencia (QR)</p>
<p class="text-slate-600 mt-1">Banco Unión · Cuenta: 00000000000000 (demo)<br>Titular: Mi Hotel · Demo · Monto: <span id="oc-qr-monto" class="font-semibold text-[#064E3B]">Bs 0</span></p>
<label class="block mt-2"><span class="text-slate-600">N° de referencia</span><input name="referencia" placeholder="Ej. 987654" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
</div>
</div>
<div class="sticky bottom-0 -mx-5 -mb-5 mt-1 border-t border-slate-200 bg-white/95 backdrop-blur px-5 py-3">
<div class="flex items-center justify-between gap-3">
<div><p class="text-[11px] text-slate-500">Total de la estadía</p><p id="oc-total-pie" class="text-lg font-semibold text-[#064E3B]">Bs 0</p></div>
<p class="text-[11px] text-slate-500 text-right max-w-[150px]">Las habitaciones quedarán ocupadas al confirmar</p>
</div>
<button id="oc-confirmar" class="mt-2 w-full bg-emerald-700 text-white rounded-xl py-3 min-h-[48px] text-sm font-semibold">Confirmar check-in</button>
</div>
</form>
</aside>
<script>
let ocTimer = null, ocPersonasSugeridas = {{ (int) $personas }};
let ocSel = [];
const ocClaseActiva = 'flex-1 rounded-lg px-3 py-2.5 min-h-[44px] border font-medium bg-[#064E3B] text-white border-[#064E3B]';
const ocClaseInactiva = 'flex-1 rounded-lg px-3 py-2.5 min-h-[44px] border border-slate-200 text-slate-700 hover:bg-slate-50';
function ciPaso(delta) {
  const campo = document.getElementById('ci-personas');
  const valor = Math.min(6, Math.max(1, (parseInt(campo.value) || 1) + delta));
  campo.value = valor;
  document.getElementById('ci-personas-texto').textContent = valor;
}
function ocAlternar(tarjeta) {
  const id = tarjeta.dataset.id;
  const i = ocSel.findIndex(s => s.id === id);
  if (i >= 0) { ocSel.splice(i, 1); } else { ocSel.push({id, numero: tarjeta.dataset.numero, piso: tarjeta.dataset.piso, tipo: tarjeta.dataset.tipo, precio: parseFloat(tarjeta.dataset.precio) || 0, capacidad: parseInt(tarjeta.dataset.capacidad) || 1}); }
  document.querySelectorAll('.oc-card').forEach(c => {
    const on = ocSel.some(s => s.id === c.dataset.id);
    c.setAttribute('aria-checked', on ? 'true' : 'false');
    c.classList.toggle('border-emerald-400', on);
    c.classList.toggle('bg-emerald-50/60', on);
    c.classList.toggle('ring-2', on);
    c.classList.toggle('ring-emerald-100', on);
    const chk = c.querySelector('.oc-check');
    if (chk) {
      chk.classList.toggle('bg-emerald-600', on);
      chk.classList.toggle('border-emerald-600', on);
      chk.classList.toggle('border-slate-300', !on);
      const ico = chk.querySelector('svg, i');
      if (ico) ico.classList.toggle('hidden', !on);
    }
    const est = c.querySelector('.oc-estado');
    if (est && !est.dataset.orig) est.dataset.orig = est.textContent;
    if (est) est.textContent = on ? 'Seleccionada ✓' : est.dataset.orig;
  });
  const barra = document.getElementById('oc-barra');
  if (!ocSel.length) { barra.classList.add('hidden'); return; }
  barra.classList.remove('hidden');
  const noches = 1;
  const total = ocSel.reduce((a, s) => a + s.precio, 0) * noches;
  document.getElementById('oc-barra-texto').textContent = ocSel.length + (ocSel.length === 1 ? ' habitación: ' : ' habitaciones: ') + ocSel.map(s => s.numero).join(', ');
  document.getElementById('oc-barra-total').textContent = 'Bs ' + total.toLocaleString('es-BO') + ' / 1 noche (referencial)';
}
function ocContinuar() {
  if (!ocSel.length) return;
  document.getElementById('form-ocupar').reset();
  document.getElementById('oc-buscar').value = '';
  ocModo('existente');
  document.getElementById('oc-caja-pago').style.display = '';
  document.getElementById('oc-caja-qr').classList.add('hidden');
  delete document.getElementById('oc-pago').dataset.tocado;
  const confirmar = document.getElementById('oc-confirmar');
  confirmar.disabled = false;
  confirmar.textContent = 'Confirmar check-in (' + ocSel.length + (ocSel.length === 1 ? ' habitación)' : ' habitaciones)');
  const nombres = ocSel.map(s => 'Hab. ' + s.numero).join(', ');
  document.getElementById('oc-titulo').textContent = nombres;
  document.getElementById('oc-piso').textContent = ocSel.length + (ocSel.length === 1 ? ' habitación seleccionada' : ' habitaciones seleccionadas');
  document.getElementById('oc-habs-nombres').textContent = '· ' + nombres;
  const cajaHabs = document.getElementById('oc-habs');
  cajaHabs.innerHTML = '';
  ocSel.forEach(s => {
    const h = document.createElement('input');
    h.type = 'hidden'; h.name = 'habitacion_ids[]'; h.value = s.id;
    cajaHabs.appendChild(h);
  });
  const lista = document.getElementById('oc-personas-lista');
  lista.innerHTML = '';
  ocSel.forEach(s => {
    const lab = document.createElement('label');
    lab.className = 'flex items-center justify-between gap-2 rounded-lg bg-white border border-slate-200 px-3 py-2';
    const txt = document.createElement('span');
    txt.className = 'text-[13px] text-slate-700';
    txt.textContent = 'Hab. ' + s.numero + ' (máx. ' + s.capacidad + ')';
    const inp = document.createElement('input');
    inp.type = 'number'; inp.name = 'personas_hab[' + s.id + ']'; inp.min = '1'; inp.max = String(s.capacidad);
    inp.value = String(Math.min(ocPersonasSugeridas, s.capacidad));
    inp.required = true;
    inp.className = 'oc-perhab w-20 border border-slate-200 rounded-lg px-2 py-1.5';
    inp.setAttribute('aria-label', 'Personas en habitación ' + s.numero);
    inp.addEventListener('input', ocTotal);
    lab.append(txt, inp);
    lista.appendChild(lab);
  });
  document.getElementById('oc-llegada').value = new Date().toTimeString().slice(0, 5);
  document.getElementById('oc-noches').value = 1;
  ocTotal();
  document.getElementById('fondo-ocupar').classList.remove('hidden');
  document.getElementById('panel-ocupar').classList.remove('translate-x-full');
  document.getElementById('panel-ocupar').scrollTop = 0;
  setTimeout(() => document.getElementById('oc-buscar').focus(), 150);
}
function cerrarOcupar() {
  document.getElementById('fondo-ocupar').classList.add('hidden');
  document.getElementById('panel-ocupar').classList.add('translate-x-full');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarOcupar(); });
function ocModo(modo) {
  const existente = modo === 'existente';
  document.getElementById('oc-huesped-id').value = '';
  document.getElementById('oc-tab-existente').className = existente ? ocClaseActiva : ocClaseInactiva;
  document.getElementById('oc-tab-nuevo').className = existente ? ocClaseInactiva : ocClaseActiva;
  document.getElementById('oc-bloque-existente').classList.toggle('hidden', !existente);
  document.getElementById('oc-bloque-nuevo').classList.toggle('hidden', existente);
  const documento = document.getElementById('oc-documento');
  const nombres = document.getElementById('oc-nombres');
  [documento, nombres, document.getElementById('oc-paterno'), document.getElementById('oc-celular')].forEach(campo => campo.disabled = existente);
  documento.required = !existente;
  nombres.required = !existente;
  if (existente) ocQuitarCliente();
}
function ocSeleccionar(huesped) {
  const nombre = [huesped.nombres, huesped.apellido_paterno, huesped.apellido_materno].filter(Boolean).join(' ');
  document.getElementById('oc-huesped-id').value = huesped.id;
  document.getElementById('oc-elegido-nombre').textContent = nombre;
  document.getElementById('oc-elegido-datos').textContent = 'CI ' + huesped.documento + (huesped.celular ? ' · ' + huesped.celular : '') + ' · ' + huesped.nivel_fidelidad.toUpperCase() + ' · ' + huesped.estadias + ' estadías';
  const badge = document.getElementById('oc-elegido-fidelidad');
  badge.textContent = huesped.nivel_fidelidad === 'vip' ? 'VIP' : huesped.nivel_fidelidad.charAt(0).toUpperCase() + huesped.nivel_fidelidad.slice(1);
  badge.className = 'shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold ' + huesped.fidelidad_badge;
  document.getElementById('oc-elegido').classList.remove('hidden');
  document.getElementById('oc-buscador').classList.add('hidden');
}
function ocQuitarCliente() {
  document.getElementById('oc-huesped-id').value = '';
  document.getElementById('oc-elegido').classList.add('hidden');
  document.getElementById('oc-buscador').classList.remove('hidden');
  document.getElementById('oc-resultados').innerHTML = '';
  const aviso = document.getElementById('oc-aviso');
  aviso.textContent = 'Escribe para buscar un cliente ya registrado.';
  aviso.className = 'text-xs mt-1 text-slate-500';
}
function ocTotal() {
  const noches = Math.min(30, Math.max(1, parseInt(document.getElementById('oc-noches').value) || 1));
  const precioNoche = ocSel.reduce((a, s) => a + s.precio, 0);
  const total = noches * precioNoche;
  document.getElementById('oc-total').value = 'Bs ' + total.toLocaleString('es-BO');
  document.getElementById('oc-total-pie').textContent = 'Bs ' + total.toLocaleString('es-BO');
  if (document.getElementById('oc-cobrar').checked && !document.getElementById('oc-pago').dataset.tocado) {
    document.getElementById('oc-pago').value = total;
  }
  document.getElementById('oc-qr-monto').textContent = 'Bs ' + (parseInt(document.getElementById('oc-pago').value) || 0).toLocaleString('es-BO');
}
document.getElementById('oc-noches').addEventListener('input', ocTotal);
document.getElementById('oc-pago').addEventListener('input', e => { e.target.dataset.tocado = '1'; ocTotal(); });
document.getElementById('oc-cobrar').addEventListener('change', e => {
  document.getElementById('oc-caja-pago').style.display = e.target.checked ? '' : 'none';
  document.getElementById('oc-caja-qr').classList.toggle('hidden', !(e.target.checked && document.getElementById('oc-forma').value === 'transferencia'));
  if (e.target.checked) { delete document.getElementById('oc-pago').dataset.tocado; ocTotal(); }
});
document.getElementById('oc-forma').addEventListener('change', e => {
  document.getElementById('oc-caja-qr').classList.toggle('hidden', !(document.getElementById('oc-cobrar').checked && e.target.value === 'transferencia'));
});
document.getElementById('oc-buscar').addEventListener('input', e => {
  clearTimeout(ocTimer);
  const texto = e.target.value.trim();
  const caja = document.getElementById('oc-resultados');
  if (texto.length < 2) { caja.innerHTML = ''; return; }
  ocTimer = setTimeout(() => {
    fetch('{{ route('huespedes.buscar') }}?q=' + encodeURIComponent(texto))
      .then(r => r.json())
      .then(d => {
        caja.innerHTML = '';
        if (!d.resultados.length) {
          const p = document.createElement('p');
          p.className = 'text-xs text-slate-500 px-1 py-2';
          p.textContent = 'Sin coincidencias. Usa "Registrar nuevo" para darlo de alta.';
          caja.appendChild(p);
          return;
        }
        d.resultados.forEach(huesped => {
          const boton = document.createElement('button');
          boton.type = 'button';
          boton.className = 'w-full text-left rounded-xl border border-slate-200 px-3 py-2.5 hover:border-emerald-400 hover:bg-emerald-50/40 flex items-start justify-between gap-2';
          const izq = document.createElement('div');
          const nombre = document.createElement('span');
          nombre.className = 'block text-[13px] font-medium text-slate-900';
          nombre.textContent = [huesped.nombres, huesped.apellido_paterno, huesped.apellido_materno].filter(Boolean).join(' ');
          const datos = document.createElement('span');
          datos.className = 'block text-[11px] text-slate-500';
          datos.textContent = 'CI ' + huesped.documento + (huesped.celular ? ' · ' + huesped.celular : '') + ' · ' + huesped.tipo;
          const fid = document.createElement('span');
          fid.className = 'block text-[11px] text-slate-500';
          fid.textContent = huesped.nivel_fidelidad.toUpperCase() + ' · ' + huesped.estadias + ' estadías · Bs ' + Number(huesped.total_gastado).toLocaleString('es-BO');
          izq.append(nombre, datos, fid);
          const badge = document.createElement('span');
          badge.className = 'shrink-0 text-[10px] px-2 py-1 rounded-full border font-semibold ' + huesped.fidelidad_badge;
          badge.textContent = huesped.nivel_fidelidad === 'vip' ? 'VIP' : huesped.nivel_fidelidad.charAt(0).toUpperCase() + huesped.nivel_fidelidad.slice(1);
          boton.append(izq, badge);
          boton.addEventListener('click', () => ocSeleccionar(huesped));
          caja.appendChild(boton);
        });
      });
  }, 300);
});
document.getElementById('form-ocupar').addEventListener('submit', e => {
  const porExistente = !document.getElementById('oc-bloque-existente').classList.contains('hidden');
  if (porExistente && !document.getElementById('oc-huesped-id').value) {
    e.preventDefault();
    document.getElementById('oc-buscador').classList.remove('hidden');
    const aviso = document.getElementById('oc-aviso');
    aviso.textContent = 'Elige un cliente registrado o usa "Registrar nuevo".';
    aviso.className = 'text-xs mt-1 font-medium text-red-600';
    document.getElementById('oc-buscar').focus();
    return;
  }
  const confirmar = document.getElementById('oc-confirmar');
  confirmar.disabled = true;
  confirmar.textContent = 'Registrando check-in…';
});
</script>
@endsection
