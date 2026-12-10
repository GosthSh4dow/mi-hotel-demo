@php
$tabCaja = request()->routeIs('cajas.indice', 'cajas.mostrar');
$tabReportes = request()->routeIs('cajas.reportes*');
$tabPagos = request()->routeIs('pagos.*');
@endphp
<nav class="bg-white rounded-xl border border-slate-200 p-1.5 flex gap-1 overflow-x-auto" role="tablist" aria-label="Caja, reportes y pagos">
<a href="{{ route('cajas.indice') }}" role="tab" aria-selected="{{ $tabCaja ? 'true' : 'false' }}" class="flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-lg text-sm whitespace-nowrap {{ $tabCaja ? 'bg-[#064E3B] text-white font-medium' : 'text-slate-600 hover:bg-slate-100' }}"><i data-lucide="calculator" class="w-4 h-4"></i>Caja</a>
<a href="{{ route('cajas.reportes') }}" role="tab" aria-selected="{{ $tabReportes ? 'true' : 'false' }}" class="flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-lg text-sm whitespace-nowrap {{ $tabReportes ? 'bg-[#064E3B] text-white font-medium' : 'text-slate-600 hover:bg-slate-100' }}"><i data-lucide="chart-column" class="w-4 h-4"></i>Reportes</a>
<a href="{{ route('pagos.indice') }}" role="tab" aria-selected="{{ $tabPagos ? 'true' : 'false' }}" class="flex items-center gap-2 px-4 py-2.5 min-h-[44px] rounded-lg text-sm whitespace-nowrap {{ $tabPagos ? 'bg-[#064E3B] text-white font-medium' : 'text-slate-600 hover:bg-slate-100' }}"><i data-lucide="wallet" class="w-4 h-4"></i>Pagos</a>
</nav>
