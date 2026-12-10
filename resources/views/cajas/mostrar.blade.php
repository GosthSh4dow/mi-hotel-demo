@extends('layouts.app')
@section('titulo', 'Caja #' . $caja->id . ' · Mi Hotel')
@section('contenido')
@include('cajas._tabs')
<div class="flex flex-wrap items-center gap-2 justify-between">
<div>
<div class="flex items-center gap-2"><h1 class="text-xl font-semibold">Caja #{{ $caja->id }}</h1>@if ($caja->estado === 'abierta')<span class="text-[11px] font-bold tracking-wide bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">ABIERTA</span>@else<span class="text-[11px] font-bold tracking-wide bg-slate-200 text-slate-600 px-2 py-0.5 rounded-full">CERRADA</span>@endif</div>
<p class="text-sm text-slate-500">Abierta por {{ $caja->usuarioApertura?->nombre_completo }} · {{ $caja->abierta_en?->format('d/m/Y H:i') }}</p>
@if ($caja->usuarioCierre)<p class="text-sm text-slate-500">Cerrada por {{ $caja->usuarioCierre->nombre_completo }} · {{ $caja->cerrada_en?->format('d/m/Y H:i') }}</p>@endif
</div>
<a href="{{ route('cajas.indice') }}" class="bg-white border border-slate-300 text-slate-800 text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:border-[#064E3B]">Volver</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
<div class="rounded-lg bg-white border border-slate-200 p-3"><p class="text-xs text-slate-500">Apertura</p><p class="text-lg font-semibold mt-0.5">Bs {{ number_format($caja->monto_apertura, 2) }}</p></div>
<div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3"><p class="text-xs text-emerald-800">Ingresos</p><p class="text-lg font-semibold text-emerald-900 mt-0.5">Bs {{ number_format($caja->totalIngresos(), 2) }}</p></div>
<div class="rounded-lg bg-amber-50 border border-amber-200 p-3"><p class="text-xs text-amber-800">Egresos</p><p class="text-lg font-semibold text-amber-900 mt-0.5">Bs {{ number_format($caja->totalEgresos(), 2) }}</p></div>
<div class="rounded-lg bg-[#064E3B] p-3"><p class="text-xs text-emerald-100">Efectivo esperado</p><p class="text-lg font-semibold text-white mt-0.5">Bs {{ number_format($esperado, 2) }}</p></div>
</div>

@if ($caja->estado === 'cerrada')
<div class="bg-white rounded-xl border border-slate-200 p-4">
<h2 class="text-sm font-semibold mb-3">Cierre</h2>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Efectivo sistema</p><p class="font-semibold mt-0.5">Bs {{ number_format($caja->monto_sistema, 2) }}</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Efectivo contado</p><p class="font-semibold mt-0.5">Bs {{ number_format($caja->monto_cierre, 2) }}</p></div>
<div class="rounded-lg {{ (float) $caja->diferencia === 0.0 ? 'bg-emerald-50 border-emerald-200' : 'bg-red-50 border-red-200' }} border p-3"><p class="text-xs {{ (float) $caja->diferencia === 0.0 ? 'text-emerald-800' : 'text-red-700' }}">Diferencia</p><p class="font-semibold mt-0.5 {{ (float) $caja->diferencia === 0.0 ? 'text-emerald-900' : 'text-red-700' }}">{{ (float) $caja->diferencia > 0 ? '+' : '' }} Bs {{ number_format($caja->diferencia, 2) }}</p></div>
<div class="rounded-lg bg-slate-50 border border-slate-200 p-3"><p class="text-xs text-slate-500">Cerrada en</p><p class="font-semibold mt-0.5 text-[13px]">{{ $caja->cerrada_en?->format('d/m/Y H:i') }}</p></div>
</div>
@if ($caja->observaciones)<p class="text-[13px] text-slate-500 mt-3">Observaciones: {{ $caja->observaciones }}</p>@endif
</div>
@endif

@if ($caja->estado === 'abierta')
<div class="grid lg:grid-cols-[400px_1fr] gap-4 items-start">
<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100 flex items-center gap-2">
<span id="mov-icono" class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 grid place-items-center"><i data-lucide="arrow-down-left" class="w-4 h-4"></i></span>
<div><h2 class="text-sm font-semibold">Registrar movimiento</h2><p id="mov-sub" class="text-[11px] text-slate-500">Entrada de dinero a la caja</p></div>
</div>
<form method="POST" action="{{ route('cajas.movimientos.guardar', $caja) }}" class="p-4 space-y-3 text-[13px]">
@csrf
<input type="hidden" name="tipo" id="mov-tipo" value="ingreso">
<div class="grid grid-cols-2 gap-1 rounded-xl bg-slate-100 p-1" role="radiogroup" aria-label="Tipo de movimiento">
<button type="button" id="mov-btn-ingreso" onclick="movTipo('ingreso')" class="rounded-lg py-2.5 min-h-[44px] text-sm font-semibold bg-white shadow text-emerald-800">+ Ingreso</button>
<button type="button" id="mov-btn-egreso" onclick="movTipo('egreso')" class="rounded-lg py-2.5 min-h-[44px] text-sm font-semibold text-slate-500 hover:text-slate-700">− Egreso</button>
</div>
<div>
<label class="block text-[13px]" for="mov-monto"><span class="text-slate-600">Monto (Bs) *</span></label>
<input id="mov-monto" name="monto" type="number" min="0.01" step="0.01" required placeholder="0.00" class="mt-1 w-full text-xl font-semibold text-[#064E3B]">
<div class="mt-1.5 flex flex-wrap gap-1.5">
<button type="button" onclick="movSumar(50)" class="px-3 py-1.5 rounded-full border border-slate-200 text-[12px] hover:border-emerald-400 hover:bg-emerald-50">+50</button>
<button type="button" onclick="movSumar(100)" class="px-3 py-1.5 rounded-full border border-slate-200 text-[12px] hover:border-emerald-400 hover:bg-emerald-50">+100</button>
<button type="button" onclick="movSumar(200)" class="px-3 py-1.5 rounded-full border border-slate-200 text-[12px] hover:border-emerald-400 hover:bg-emerald-50">+200</button>
<button type="button" onclick="movSumar(500)" class="px-3 py-1.5 rounded-full border border-slate-200 text-[12px] hover:border-emerald-400 hover:bg-emerald-50">+500</button>
<button type="button" onclick="document.getElementById('mov-monto').value='';movVistaPrevia();document.getElementById('mov-monto').focus()" class="px-3 py-1.5 rounded-full border border-slate-200 text-[12px] text-slate-500 hover:border-red-300 hover:text-red-600">Limpiar</button>
</div>
</div>
<div>
<label class="block text-[13px]" for="mov-concepto"><span class="text-slate-600">Concepto *</span></label>
<input id="mov-concepto" name="concepto" required placeholder="Ej. Pago hab. 401" maxlength="150" class="mt-1 w-full">
<div id="mov-chips" class="mt-1.5 flex flex-wrap gap-1.5"></div>
</div>
<div>
<span class="block text-[13px] text-slate-600 mb-1">Método</span>
<input type="hidden" name="metodo" id="mov-metodo" value="efectivo">
<div class="grid grid-cols-4 gap-1.5" role="radiogroup" aria-label="Método">
<button type="button" data-metodo="efectivo" onclick="movMetodo('efectivo')" class="mov-metodo rounded-lg border py-2 min-h-[44px] text-[12px] font-medium">Efectivo</button>
<button type="button" data-metodo="transferencia" onclick="movMetodo('transferencia')" class="mov-metodo rounded-lg border py-2 min-h-[44px] text-[12px] font-medium">Transf.</button>
<button type="button" data-metodo="qr" onclick="movMetodo('qr')" class="mov-metodo rounded-lg border py-2 min-h-[44px] text-[12px] font-medium">QR</button>
<button type="button" data-metodo="tarjeta" onclick="movMetodo('tarjeta')" class="mov-metodo rounded-lg border py-2 min-h-[44px] text-[12px] font-medium">Tarjeta</button>
</div>
</div>
<div id="mov-caja-ref" class="hidden">
<label class="block text-[13px]" for="mov-referencia"><span class="text-slate-600">Referencia</span></label>
<input id="mov-referencia" name="referencia" placeholder="N° operación o voucher" maxlength="100" class="mt-1 w-full">
</div>
<div class="rounded-xl bg-slate-50 border border-slate-200 px-3 py-2.5 flex items-center justify-between gap-2">
<span class="text-[12px] text-slate-500">Saldo después</span>
<span id="mov-previo" class="font-semibold text-[#064E3B]">Bs {{ number_format($caja->monto_apertura + $caja->movimientos->sum(fn($m) => $m->tipo === 'ingreso' ? (float) $m->monto : -(float) $m->monto), 2) }}</span>
</div>
<button id="mov-guardar" class="w-full text-white text-sm font-semibold px-4 py-3 min-h-[48px] rounded-xl bg-emerald-700 hover:bg-emerald-800">Guardar ingreso</button>
</form>
</div>
<script>
(function(){
const saldoBase = {{ (float) ($caja->monto_apertura + $caja->movimientos->sum(fn($m) => $m->tipo === 'ingreso' ? (float) $m->monto : -(float) $m->monto)) }};
const conceptos = {
  ingreso: ['Pago habitación', 'Anticipo reserva', 'Consumo extra', 'Devolución'],
  egreso: ['Compra limpieza', 'Proveedor', 'Servicios', 'Mantenimiento']
};
window.movTipo = function(tipo){
  document.getElementById('mov-tipo').value = tipo;
  const esIngreso = tipo === 'ingreso';
  document.getElementById('mov-btn-ingreso').className = 'rounded-lg py-2.5 min-h-[44px] text-sm font-semibold ' + (esIngreso ? 'bg-white shadow text-emerald-800' : 'text-slate-500 hover:text-slate-700');
  document.getElementById('mov-btn-egreso').className = 'rounded-lg py-2.5 min-h-[44px] text-sm font-semibold ' + (!esIngreso ? 'bg-white shadow text-amber-700' : 'text-slate-500 hover:text-slate-700');
  document.getElementById('mov-icono').className = 'w-8 h-8 rounded-lg grid place-items-center ' + (esIngreso ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-700');
  document.getElementById('mov-icono').innerHTML = '<i data-lucide="' + (esIngreso ? 'arrow-down-left' : 'arrow-up-right') + '" class="w-4 h-4"></i>';
  document.getElementById('mov-sub').textContent = esIngreso ? 'Entrada de dinero a la caja' : 'Salida de dinero de la caja';
  const guardar = document.getElementById('mov-guardar');
  guardar.textContent = esIngreso ? 'Guardar ingreso' : 'Guardar egreso';
  guardar.className = 'w-full text-white text-sm font-semibold px-4 py-3 min-h-[48px] rounded-xl ' + (esIngreso ? 'bg-emerald-700 hover:bg-emerald-800' : 'bg-amber-600 hover:bg-amber-700');
  const chips = document.getElementById('mov-chips');
  chips.innerHTML = '';
  conceptos[tipo].forEach(c => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = 'px-2.5 py-1.5 rounded-full bg-slate-100 border border-slate-200 text-[12px] text-slate-600 hover:border-emerald-400 hover:bg-emerald-50';
    b.textContent = c;
    b.onclick = () => { document.getElementById('mov-concepto').value = c; movVistaPrevia(); };
    chips.appendChild(b);
  });
  if (window.lucide) lucide.createIcons();
  movVistaPrevia();
};
window.movSumar = function(n){
  const campo = document.getElementById('mov-monto');
  campo.value = (Math.round(((parseFloat(campo.value) || 0) + n) * 100) / 100).toString();
  movVistaPrevia();
};
window.movMetodo = function(m){
  document.getElementById('mov-metodo').value = m;
  document.querySelectorAll('.mov-metodo').forEach(b => {
    const on = b.dataset.metodo === m;
    b.className = 'mov-metodo rounded-lg border py-2 min-h-[44px] text-[12px] font-medium ' + (on ? 'border-emerald-500 bg-emerald-50 text-emerald-800 font-semibold' : 'border-slate-200 text-slate-600 hover:border-slate-300');
  });
  document.getElementById('mov-caja-ref').classList.toggle('hidden', m === 'efectivo');
  movVistaPrevia();
};
window.movVistaPrevia = function(){
  const tipo = document.getElementById('mov-tipo').value;
  const monto = parseFloat(document.getElementById('mov-monto').value) || 0;
  const despues = saldoBase + (tipo === 'ingreso' ? monto : -monto);
  const el = document.getElementById('mov-previo');
  el.textContent = 'Bs ' + despues.toLocaleString('es-BO', { minimumFractionDigits: 2 }) + (monto > 0 ? (tipo === 'ingreso' ? '  (+Bs ' + monto.toLocaleString('es-BO') + ')' : '  (−Bs ' + monto.toLocaleString('es-BO') + ')') : '');
  el.className = 'font-semibold ' + (despues < 0 ? 'text-red-600' : 'text-[#064E3B]');
  document.getElementById('mov-guardar').disabled = !(monto >= 0.01);
};
document.getElementById('mov-monto').addEventListener('input', movVistaPrevia);
document.getElementById('mov-concepto').addEventListener('input', movVistaPrevia);
movTipo('ingreso'); movMetodo('efectivo');
})();
</script>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
<div class="px-4 py-3 border-b border-slate-100"><h2 class="text-sm font-semibold">Flujo de caja</h2></div>
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[720px]">
<thead><tr class="text-left text-xs text-slate-500 border-b border-slate-100 bg-slate-50/60"><th class="px-4 py-2.5 font-medium">Hora</th><th class="px-3 py-2.5 font-medium">Tipo</th><th class="px-3 py-2.5 font-medium">Concepto</th><th class="px-3 py-2.5 font-medium">Método</th><th class="px-3 py-2.5 font-medium">Usuario</th><th class="px-3 py-2.5 font-medium text-right">Monto</th><th class="px-3 py-2.5 font-medium text-right">Saldo</th></tr></thead>
<tbody class="divide-y divide-slate-100">
<tr class="bg-slate-50/60"><td class="px-4 py-2.5 text-slate-500 text-xs">{{ $caja->abierta_en?->format('d/m H:i') }}</td><td class="px-3 py-2.5"><span class="text-[11px] font-semibold px-1.5 py-0.5 rounded bg-slate-200 text-slate-700">Apertura</span></td><td class="px-3 py-2.5">Efectivo inicial</td><td class="px-3 py-2.5 text-slate-500">—</td><td class="px-3 py-2.5 text-slate-600 text-[13px]">{{ $caja->usuarioApertura?->nombre_completo }}</td><td class="px-3 py-2.5 text-right font-semibold">+ Bs {{ number_format($caja->monto_apertura, 2) }}</td><td class="px-3 py-2.5 text-right font-semibold">Bs {{ number_format($caja->monto_apertura, 2) }}</td></tr>
@php $saldo = (float) $caja->monto_apertura; @endphp
@forelse ($caja->movimientos as $movimiento)
@php $saldo += $movimiento->tipo === 'ingreso' ? (float) $movimiento->monto : -1 * (float) $movimiento->monto; @endphp
<tr class="hover:bg-slate-50">
<td class="px-4 py-2.5 text-slate-500 text-xs">{{ $movimiento->created_at->format('d/m H:i') }}</td>
<td class="px-3 py-2.5"><span class="text-[11px] font-semibold px-1.5 py-0.5 rounded {{ $movimiento->tipo === 'ingreso' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ ucfirst($movimiento->tipo) }}</span></td>
<td class="px-3 py-2.5">{{ $movimiento->concepto }}@if ($movimiento->referencia)<span class="text-slate-400 text-xs"> · {{ $movimiento->referencia }}</span>@endif</td>
<td class="px-3 py-2.5 capitalize text-slate-600 text-[13px]">{{ $movimiento->metodo }}</td>
<td class="px-3 py-2.5 text-slate-600 text-[13px]">{{ $movimiento->usuario?->nombre_completo ?? '—' }}</td>
<td class="px-3 py-2.5 text-right font-semibold {{ $movimiento->tipo === 'ingreso' ? 'text-emerald-800' : 'text-amber-800' }}">{{ $movimiento->tipo === 'ingreso' ? '+' : '−' }} Bs {{ number_format($movimiento->monto, 2) }}</td>
<td class="px-3 py-2.5 text-right font-medium">Bs {{ number_format($saldo, 2) }}</td>
</tr>
@empty
<tr><td colspan="7" class="px-4 py-4 text-center text-[13px] text-slate-500">Sin movimientos registrados.</td></tr>
@endforelse
</tbody>
</table></div>
</div>
@if ($caja->estado === 'abierta')
</div>
@endif
@endif

@if ($caja->estado === 'abierta')
<div id="cierre" class="bg-white rounded-xl border border-slate-200 p-4 max-w-xl">
<h2 class="text-sm font-semibold">Cerrar caja</h2>
<p class="text-[13px] text-slate-500 mt-1">Cuenta el efectivo físico. El sistema compara contra el esperado y guarda la diferencia con tu usuario y la hora.</p>
<form method="POST" action="{{ route('cajas.cerrar', $caja) }}" class="mt-3 space-y-3 text-[13px]">
@csrf
<div class="grid grid-cols-2 gap-3">
<label class="block"><span class="text-slate-600">Efectivo esperado</span><input readonly value="Bs {{ number_format($esperado, 2) }}" class="mt-1 w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] font-semibold text-[#064E3B]"></label>
<label class="block"><span class="text-slate-600">Efectivo contado (Bs) *</span><input id="caja-contado" name="monto_cierre" type="number" min="0" step="0.01" value="{{ $esperado }}" required data-esperado="{{ $esperado }}" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
</div>
<p id="caja-diferencia" class="text-[13px] font-medium text-emerald-800">Diferencia: Bs 0,00</p>
<label class="block"><span class="text-slate-600">Observaciones del cierre</span><input name="observaciones" placeholder="Opcional" class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px]"></label>
<button class="w-full bg-slate-900 text-white text-sm font-medium px-4 py-2.5 min-h-[44px] rounded-lg hover:bg-slate-700" onclick="return confirm('¿Cerrar la caja #{{ $caja->id }}? Ya no admitirá movimientos.')">Cerrar caja</button>
</form>
</div>
<script>
const contado = document.getElementById('caja-contado');
const aviso = document.getElementById('caja-diferencia');
function verDiferencia() {
  const esperado = parseFloat(contado.dataset.esperado) || 0;
  const real = parseFloat(contado.value) || 0;
  const diferencia = Math.round((real - esperado) * 100) / 100;
  aviso.textContent = 'Diferencia: ' + (diferencia > 0 ? '+' : '') + ' Bs ' + diferencia.toLocaleString('es-BO', { minimumFractionDigits: 2 });
  aviso.className = 'text-[13px] font-medium ' + (diferencia === 0 ? 'text-emerald-800' : 'text-red-600');
}
contado.addEventListener('input', verDiferencia);
verDiferencia();
</script>
@endif
@endsection
