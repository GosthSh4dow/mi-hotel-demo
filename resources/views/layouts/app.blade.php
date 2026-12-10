<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('titulo', 'Mi Hotel')</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body{font-family:Inter,system-ui,sans-serif;background:radial-gradient(1100px 520px at 105% -10%,#D1FAE5 0%,transparent 60%),radial-gradient(900px 480px at -10% 110%,#ECFDF5 0%,transparent 55%),#f4f7fb}
a:focus-visible,button:focus-visible,input:focus-visible,select:focus-visible,textarea:focus-visible{outline:3px solid #064E3B;outline-offset:2px;border-radius:8px}
::selection{background:#A7F3D0;color:#064E3B}
.sidebar-esmeralda{background:linear-gradient(165deg,#061A3F 0%,#064E3B 38%,#0B4A6F 72%,#00A86B 100%)}
.burbuja{position:absolute;border-radius:9999px;filter:blur(44px);opacity:.5;animation:flotar 16s ease-in-out infinite alternate}
.burbuja-1{width:230px;height:230px;top:-50px;left:-70px;background:#059669}
.burbuja-2{width:190px;height:190px;bottom:16%;right:-80px;background:#34D399;animation-delay:-6s}
.burbuja-3{width:150px;height:150px;top:42%;left:-60px;background:#10B981;animation-delay:-3s}
.ola{animation:ola 16s linear infinite}
.nav-esmeralda{position:relative;overflow:hidden;transition:background-color .3s ease,color .3s ease,transform .3s ease,box-shadow .3s ease}
.nav-esmeralda::after{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 15%,rgba(255,255,255,.18) 50%,transparent 85%);transform:translateX(-130%);transition:transform .6s ease}
.nav-esmeralda:hover::after{transform:translateX(130%)}
.activo-esmeralda{box-shadow:0 12px 28px -14px rgba(52,211,153,.9),inset 0 1px 0 rgba(255,255,255,.25)}
.activo-esmeralda::before{content:"";position:absolute;left:0;top:50%;transform:translateY(-50%);width:3px;height:22px;border-radius:0 4px 4px 0;background:#6EE7B7;box-shadow:0 0 12px #34D399}
.entrada{animation:subir .45s cubic-bezier(.2,.8,.2,1) both}
.hoja{animation:hojaSubir .3s cubic-bezier(.2,.8,.2,1) both}
.scroll-suave{scrollbar-width:thin;scrollbar-color:rgba(255,255,255,.25) transparent}
.scroll-suave::-webkit-scrollbar{width:5px}
.scroll-suave::-webkit-scrollbar-thumb{background:rgba(255,255,255,.25);border-radius:9999px}
main form input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]):not(.w-36):not(#res-buscar-cliente),
main form select,
main form textarea{border-radius:.75rem!important;border:1px solid #dbe3ee!important;background:#fff!important;padding:.6rem .8rem!important;min-height:44px;font-size:.875rem;color:#1e293b;transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease}
main form select{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='%2364748b' stroke-width='1.8' stroke-linecap='round'%3E%3Cpath d='M6 8l4 4 4-4'/%3E%3C/svg%3E")!important;background-repeat:no-repeat!important;background-position:right .7rem center!important;background-size:15px!important;padding-right:2.1rem!important;cursor:pointer}
main form textarea{min-height:80px;resize:vertical}
main form input:hover:not(:focus):not([readonly]):not(.w-36):not(#res-buscar-cliente),main form select:hover:not(:focus),main form textarea:hover:not(:focus){border-color:#6EE7B7!important}
main form input:focus:not(.w-36):not(#res-buscar-cliente),main form select:focus,main form textarea:focus{outline:none!important;border-color:#059669!important;background:#fff!important;box-shadow:0 0 0 4px rgba(5,150,105,.14)!important}
#res-buscar-cliente:focus{outline:none!important;border-color:#059669!important;box-shadow:0 0 0 4px rgba(5,150,105,.14)!important}
main form input[readonly]{background:#f8fafc!important;color:#475569}
main form input::placeholder,main form textarea::placeholder{color:#94a3b8}
main form input[type="checkbox"],main form input[type="radio"]{accent-color:#059669;width:16px;height:16px}
main form button{transition:transform .2s ease,box-shadow .2s ease,filter .2s ease}
main form button:hover{transform:translateY(-1px);box-shadow:0 10px 20px -14px rgba(6,78,59,.65)}
main form button:active{transform:translateY(0)}
main button:disabled{opacity:.55;cursor:not-allowed;transform:none!important;box-shadow:none!important}
.tab-inferior[aria-current="page"] .icono-tab{background:rgba(5,150,105,.13);color:#064E3B}
.tab-inferior[aria-current="page"]{font-weight:600}
main h1{letter-spacing:-.025em;color:#0f172a}
main h2{letter-spacing:-.01em;color:#0f172a}
main > div:has(h1){position:relative;overflow:hidden;background:rgba(255,255,255,.85);backdrop-filter:blur(16px);border:1px solid #D1FAE5;border-radius:1.15rem;padding:1rem 1.15rem;box-shadow:0 1px 2px rgba(6,78,59,.04),0 22px 50px -38px rgba(6,78,59,.55)}
main > div:has(h1)::before{content:"";position:absolute;left:0;top:0;bottom:0;width:4px;background:linear-gradient(180deg,#34D399,#064E3B)}
main > div:has(h1)::after{content:"";position:absolute;right:-70px;top:-110px;width:240px;height:240px;border-radius:9999px;background:radial-gradient(circle,rgba(52,211,153,.18),transparent 68%);pointer-events:none}
main > div:has(h1) > *{position:relative;z-index:1}
main > div:has(h1) p{color:#64748b}
main .bg-white.rounded-xl{border-radius:1rem;box-shadow:0 1px 2px rgba(6,78,59,.04),0 18px 44px -36px rgba(6,78,59,.55)}
main table thead tr{background:linear-gradient(180deg,#f8fafc,#ECFDF5)!important}
main table thead th{text-transform:uppercase;letter-spacing:.045em;font-size:.68rem}
main table tbody tr{transition:background-color .18s ease}
main table tbody tr:hover{background:#ECFDF5!important}
main a[class*="bg-[#064E3B]"],main button[class*="bg-[#064E3B]"]{background:linear-gradient(135deg,#064E3B 0%,#00A86B 100%)!important;box-shadow:0 10px 22px -16px rgba(6,78,59,.85);transition:transform .2s ease,box-shadow .2s ease,filter .2s ease}
main a[class*="bg-[#064E3B]"]:hover,main button[class*="bg-[#064E3B]"]:hover{background:linear-gradient(135deg,#022C22 0%,#059669 100%)!important;transform:translateY(-1px);box-shadow:0 14px 26px -16px rgba(6,78,59,.9)}
main a[class*="bg-emerald-700"],main button[class*="bg-emerald-700"]{background:linear-gradient(135deg,#00A86B 0%,#065F46 100%)!important;box-shadow:0 10px 22px -16px rgba(14,116,144,.9);transition:transform .2s ease,box-shadow .2s ease}
main a[class*="bg-emerald-700"]:hover,main button[class*="bg-emerald-700"]:hover{background:linear-gradient(135deg,#059669 0%,#00A86B 100%)!important;transform:translateY(-1px)}
main a.border,main button.border{transition:border-color .2s ease,background-color .2s ease,transform .2s ease}
main a.border:hover,main button.border:hover{border-color:#7dd3fc}
@keyframes flotar{from{transform:translate3d(0,0,0) scale(1)}to{transform:translate3d(24px,-30px,0) scale(1.16)}}
@keyframes ola{from{transform:translateX(0)}to{transform:translateX(-50%)}}
@keyframes subir{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@keyframes hojaSubir{from{opacity:.5;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body class="text-slate-800 min-h-screen antialiased">
@include('parciales.demo-cta')
@php
$iniciales = collect(explode(' ', trim(auth()->user()->nombre_completo)))->filter()->take(2)->map(fn ($parte) => mb_strtoupper(mb_substr($parte, 0, 1)))->implode('');
$menuActivo = request()->routeIs('reservas.salidas', 'habitaciones.*', 'pisos.*', 'huespedes.*', 'usuarios.*');
@endphp
<div class="flex min-h-screen">
<aside class="sidebar-esmeralda relative hidden md:flex w-60 xl:w-64 shrink-0 flex-col sticky top-0 h-screen overflow-hidden text-white">
<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true"><span class="burbuja burbuja-1"></span><span class="burbuja burbuja-2"></span><span class="burbuja burbuja-3"></span></div>
<div class="pointer-events-none absolute bottom-0 left-0 w-[200%] h-24 opacity-20 ola" aria-hidden="true">
<svg viewBox="0 0 800 100" preserveAspectRatio="none" class="w-full h-full"><path d="M0 55 C 100 15 100 95 200 55 C 300 15 300 95 400 55 C 500 15 500 95 600 55 C 700 15 700 95 800 55 V100 H0 Z" fill="#34D399"/></svg>
</div>

<div class="relative px-5 pt-6 pb-5 flex items-center gap-3">
<span class="rounded-xl overflow-hidden ring-1 ring-white/30 shadow-lg shadow-emerald-950/40">@include('parciales.logo', ['tamano' => 'w-10 h-10'])</span>
<div><p class="font-semibold text-[15px] leading-none text-white tracking-tight">Mi Hotel</p><p class="text-[11px] text-emerald-100/70 mt-1">Demo · Bolivia</p></div>
</div>

<nav class="relative flex-1 overflow-y-auto scroll-suave px-3 pb-2 space-y-1 text-sm" aria-label="Principal">
<a href="{{ route('tablero') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('tablero') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="layout-dashboard" class="w-[18px] h-[18px] {{ request()->routeIs('tablero') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Tablero</span>@if (request()->routeIs('tablero'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('reservas.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('reservas.*') && ! request()->routeIs('reservas.ocupar*', 'reservas.salidas') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="calendar-days" class="w-[18px] h-[18px] {{ request()->routeIs('reservas.*') && ! request()->routeIs('reservas.ocupar*', 'reservas.salidas') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Reservas</span>@if (request()->routeIs('reservas.*') && ! request()->routeIs('reservas.ocupar*', 'reservas.salidas'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('reservas.ocupar') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('reservas.ocupar*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="log-in" class="w-[18px] h-[18px] {{ request()->routeIs('reservas.ocupar*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Check-in</span>@if (request()->routeIs('reservas.ocupar*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('reservas.salidas') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('reservas.salidas') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="log-out" class="w-[18px] h-[18px] {{ request()->routeIs('reservas.salidas') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Check-out</span>@if (request()->routeIs('reservas.salidas'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('habitaciones.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('habitaciones.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="bed-double" class="w-[18px] h-[18px] {{ request()->routeIs('habitaciones.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Habitaciones</span>@if (request()->routeIs('habitaciones.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('pisos.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('pisos.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="layers" class="w-[18px] h-[18px] {{ request()->routeIs('pisos.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Pisos</span>@if (request()->routeIs('pisos.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('huespedes.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('huespedes.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="users" class="w-[18px] h-[18px] {{ request()->routeIs('huespedes.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Huéspedes</span>@if (request()->routeIs('huespedes.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('cajas.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('cajas.*', 'pagos.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="calculator" class="w-[18px] h-[18px] {{ request()->routeIs('cajas.*', 'pagos.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Caja</span>@if (request()->routeIs('cajas.*', 'pagos.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('reportes.general') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('reportes.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="chart-column" class="w-[18px] h-[18px] {{ request()->routeIs('reportes.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Reportes</span>@if (request()->routeIs('reportes.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
@if (auth()->user()->esAdmin())
<a href="{{ route('usuarios.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('usuarios.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="shield-check" class="w-[18px] h-[18px] {{ request()->routeIs('usuarios.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Usuarios</span>@if (request()->routeIs('usuarios.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
<a href="{{ route('respaldos.indice') }}" class="nav-esmeralda flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('respaldos.*') ? 'bg-white/15 text-white font-medium activo-esmeralda' : 'text-emerald-50/75 hover:bg-white/10 hover:text-white' }}"><i data-lucide="database" class="w-[18px] h-[18px] {{ request()->routeIs('respaldos.*') ? 'text-emerald-300' : 'text-emerald-200/70' }}"></i><span>Respaldos</span>@if (request()->routeIs('respaldos.*'))<span class="ml-auto w-1.5 h-1.5 rounded-full bg-emerald-300 shadow-[0_0_8px_2px_rgba(52,211,153,.7)]"></span>@endif</a>
@endif
</nav>

<div class="relative p-3">
<div class="rounded-2xl bg-white/10 backdrop-blur border border-white/15 p-3 shadow-lg shadow-emerald-950/20">
<div class="flex items-center gap-2.5">
<span class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-200 to-emerald-500 text-[#022C22] text-xs font-bold grid place-items-center shrink-0">{{ $iniciales }}</span>
<div class="min-w-0"><p class="text-[13px] font-medium text-white truncate">{{ auth()->user()->nombre_completo }}</p><p class="text-[11px] text-emerald-100/70 capitalize">{{ auth()->user()->rol }}</p></div>
</div>
<form method="POST" action="{{ route('salir') }}" class="mt-2.5">@csrf<button class="w-full text-[12px] py-2 min-h-[38px] rounded-lg bg-white/10 hover:bg-white/20 border border-white/10 transition">Salir</button></form>
</div>
</div>
</aside>

<div class="flex-1 min-w-0">
<main class="w-full px-3 sm:px-5 pt-[calc(1rem+env(safe-area-inset-top))] pb-28 md:py-6 md:pb-6 space-y-5 entrada">
@if (session('ok'))
<div role="status" class="rounded-xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 text-sm px-4 py-3">{{ session('ok') }}</div>
@endif
@if (session('error'))
<div role="alert" class="rounded-xl bg-red-50/90 border border-red-200 text-red-800 text-sm px-4 py-3">{{ session('error') }}</div>
@endif
@if ($errors->any())
<div role="alert" class="rounded-xl bg-red-50/90 border border-red-200 text-red-800 text-sm px-4 py-3"><ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
@yield('contenido')
<footer class="text-center text-[12px] text-slate-500 pt-2">Demo · Ningún usuario puede eliminar · <a class="text-[#00A86B] font-semibold hover:underline" target="_blank" rel="noopener" href="https://wa.me/59163668487?text=Hola%2C%20vi%20el%20demo%20de%20Mi%20Hotel%20y%20me%20gust%C3%B3.">¿Te gustó? Hacemos sistemas a medida → WhatsApp +591 63668487</a></footer>
</main>
</div>
</div>

<nav class="md:hidden fixed bottom-0 inset-x-0 z-40" aria-label="Menú inferior">
<div class="mx-2 mb-2 rounded-2xl border border-slate-200/80 bg-white/85 backdrop-blur-xl shadow-[0_12px_40px_-12px_rgba(6,78,59,.45)] px-1.5 pt-1.5 pb-[calc(0.375rem+env(safe-area-inset-bottom))]">
<div class="grid grid-cols-5">
<a href="{{ route('tablero') }}" class="tab-inferior flex flex-col items-center justify-center gap-1 py-1.5 min-h-[52px] rounded-xl text-[10px] font-medium {{ request()->routeIs('tablero') ? 'text-[#064E3B]' : 'text-slate-500' }}" @if (request()->routeIs('tablero')) aria-current="page" @endif>
<span class="icono-tab relative grid place-items-center w-9 h-7 rounded-full transition-colors"><i data-lucide="layout-dashboard" class="w-5 h-5"></i></span>
Tablero
</a>
<a href="{{ route('reservas.indice') }}" class="tab-inferior flex flex-col items-center justify-center gap-1 py-1.5 min-h-[52px] rounded-xl text-[10px] font-medium {{ request()->routeIs('reservas.*') && ! request()->routeIs('reservas.ocupar*', 'reservas.salidas') ? 'text-[#064E3B]' : 'text-slate-500' }}" @if (request()->routeIs('reservas.*') && ! request()->routeIs('reservas.ocupar*', 'reservas.salidas')) aria-current="page" @endif>
<span class="icono-tab relative grid place-items-center w-9 h-7 rounded-full transition-colors"><i data-lucide="calendar-days" class="w-5 h-5"></i></span>
Reservas
</a>
<a href="{{ route('reservas.ocupar') }}" class="tab-inferior flex flex-col items-center justify-center gap-1 -mt-5 min-h-[52px] text-[10px] font-semibold {{ request()->routeIs('reservas.ocupar*') ? 'text-[#064E3B]' : 'text-slate-500' }}" @if (request()->routeIs('reservas.ocupar*')) aria-current="page" @endif>
<span class="icono-tab grid place-items-center w-14 h-14 rounded-full bg-gradient-to-br from-emerald-500 to-[#064E3B] text-white shadow-lg shadow-emerald-600/40 ring-4 ring-white/90"><i data-lucide="log-in" class="w-6 h-6"></i></span>
Check-in
</a>
<a href="{{ route('cajas.indice') }}" class="tab-inferior flex flex-col items-center justify-center gap-1 py-1.5 min-h-[52px] rounded-xl text-[10px] font-medium {{ request()->routeIs('cajas.*', 'pagos.*') ? 'text-[#064E3B]' : 'text-slate-500' }}" @if (request()->routeIs('cajas.*', 'pagos.*')) aria-current="page" @endif>
<span class="icono-tab relative grid place-items-center w-9 h-7 rounded-full transition-colors"><i data-lucide="calculator" class="w-5 h-5"></i></span>
Caja
</a>
<button type="button" onclick="abrirHoja()" class="tab-inferior flex flex-col items-center justify-center gap-1 py-1.5 min-h-[52px] rounded-xl text-[10px] font-medium {{ $menuActivo ? 'text-[#064E3B]' : 'text-slate-500' }}" @if ($menuActivo) aria-current="page" @endif aria-label="Más opciones">
<span class="icono-tab relative grid place-items-center w-9 h-7 rounded-full transition-colors"><i data-lucide="menu" class="w-5 h-5"></i></span>
Menú
</button>
</div>
</div>
</nav>

<div id="hoja" class="fixed inset-0 z-50 hidden md:hidden" aria-hidden="true">
<div class="absolute inset-0 bg-slate-900/45 backdrop-blur-sm" onclick="cerrarHoja()"></div>
<div role="dialog" aria-modal="true" aria-label="Menú de la aplicación" class="hoja absolute inset-x-0 bottom-0 rounded-t-3xl bg-white shadow-2xl p-4 pb-[calc(1rem+env(safe-area-inset-bottom))]">
<div class="mx-auto w-10 h-1 rounded-full bg-slate-300"></div>
<div class="flex items-center justify-between mt-4">
<div class="flex items-center gap-2.5 min-w-0">
<span class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-200 to-emerald-500 text-[#022C22] text-xs font-bold grid place-items-center shrink-0">{{ $iniciales }}</span>
<div class="min-w-0"><p class="text-sm font-semibold text-slate-900 truncate">{{ auth()->user()->nombre_completo }}</p><p class="text-[11px] text-slate-500 capitalize">{{ auth()->user()->rol }}</p></div>
</div>
<button type="button" onclick="cerrarHoja()" class="grid place-items-center w-10 h-10 rounded-full border border-slate-200 text-slate-500" aria-label="Cerrar menú"><i data-lucide="x" class="w-5 h-5"></i></button>
</div>
@php
$claseHoja = 'flex items-center gap-2 px-3 py-3 min-h-[48px] rounded-xl border transition-colors';
$hojaActiva = 'border-emerald-300 bg-emerald-50 text-[#064E3B] font-medium';
$hojaNormal = 'border-slate-200 bg-slate-50/70 text-slate-700 hover:border-emerald-300';
@endphp
<div class="grid grid-cols-2 gap-2 mt-4 text-sm">
<a href="{{ route('reservas.salidas') }}" class="{{ $claseHoja }} {{ request()->routeIs('reservas.salidas') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('reservas.salidas')) aria-current="page" @endif><i data-lucide="log-out" class="w-4 h-4 text-emerald-700"></i>Check-out</a>
<a href="{{ route('habitaciones.indice') }}" class="{{ $claseHoja }} {{ request()->routeIs('habitaciones.*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('habitaciones.*')) aria-current="page" @endif><i data-lucide="bed-double" class="w-4 h-4 text-emerald-700"></i>Habitaciones</a>
<a href="{{ route('pisos.indice') }}" class="{{ $claseHoja }} {{ request()->routeIs('pisos.*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('pisos.*')) aria-current="page" @endif><i data-lucide="layers" class="w-4 h-4 text-emerald-700"></i>Pisos</a>
<a href="{{ route('huespedes.indice') }}" class="{{ $claseHoja }} {{ request()->routeIs('huespedes.*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('huespedes.*')) aria-current="page" @endif><i data-lucide="users" class="w-4 h-4 text-emerald-700"></i>Huéspedes</a>
@if (auth()->user()->esAdmin())
<a href="{{ route('usuarios.indice') }}" class="{{ $claseHoja }} {{ request()->routeIs('usuarios.*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('usuarios.*')) aria-current="page" @endif><i data-lucide="shield-check" class="w-4 h-4 text-emerald-700"></i>Usuarios</a>
@endif
<a href="{{ route('cajas.reportes') }}" class="{{ $claseHoja }} {{ request()->routeIs('cajas.reportes*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('cajas.reportes*')) aria-current="page" @endif><i data-lucide="chart-column" class="w-4 h-4 text-emerald-700"></i>Reportes</a>
<a href="{{ route('reportes.general') }}" class="{{ $claseHoja }} {{ request()->routeIs('reportes.*') ? $hojaActiva : $hojaNormal }}" @if (request()->routeIs('reportes.*')) aria-current="page" @endif><i data-lucide="file-text" class="w-4 h-4 text-emerald-700"></i>Contabilidad</a>
</div>
<form method="POST" action="{{ route('salir') }}" class="mt-3">@csrf<button class="w-full text-sm font-medium py-3 min-h-[48px] rounded-xl bg-red-50 text-red-700 border border-red-100 hover:bg-red-100 transition">Cerrar sesión</button></form>
</div>
</div>

<script>
lucide.createIcons();
function abrirHoja(){const hoja=document.getElementById('hoja');hoja.classList.remove('hidden');hoja.setAttribute('aria-hidden','false');document.body.style.overflow='hidden'}
function cerrarHoja(){const hoja=document.getElementById('hoja');hoja.classList.add('hidden');hoja.setAttribute('aria-hidden','true');document.body.style.overflow=''}
document.addEventListener('keydown',function(e){if(e.key==='Escape'){cerrarHoja()}});
window.addEventListener('resize',function(){if(window.innerWidth>=768){cerrarHoja()}});
</script>
</body>
</html>
