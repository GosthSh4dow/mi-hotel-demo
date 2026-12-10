@extends('layouts.invitado')
@section('titulo', 'Entrar · Mi Hotel')
@section('contenido')
<div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
<h1 class="font-semibold text-xl text-slate-900">Mi Hotel · Demo</h1>
<p class="text-sm text-slate-500 mt-1">Sistema hotelero multiusuario · 5 cuentas de prueba, clave: hotel123</p>
@if ($errors->any())
<div class="mt-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm px-3 py-2"><ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<form method="POST" action="{{ route('entrar.enviar') }}" class="mt-4 space-y-3">
@csrf
<label class="block text-[13px]"><span class="text-slate-600">Usuario</span><input name="usuario" value="{{ old('usuario') }}" required autofocus class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] text-sm outline-none focus:border-[#064E3B]"></label>
<label class="block text-[13px]"><span class="text-slate-600">Clave</span><input name="clave" type="password" required class="mt-1 w-full border border-slate-200 rounded-lg px-3 py-2.5 min-h-[44px] text-sm outline-none focus:border-[#064E3B]"></label>
<label class="flex items-center gap-2 text-[13px] text-slate-600"><input type="checkbox" name="recordar" value="1" class="accent-[#064E3B]">Recordarme</label>
<button class="w-full bg-[#064E3B] text-white rounded-lg py-2 text-sm font-medium hover:bg-[#022C22]">Entrar</button>
</form>
<div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50/60 p-3 text-xs text-slate-600">
<p class="font-semibold text-emerald-800 mb-2">Cuentas demo · clave <span class="font-mono">hotel123</span></p>
<ul class="space-y-1">
<li><span class="font-mono font-semibold">admin</span> · Sofía (administradora)</li>
<li><span class="font-mono font-semibold">supervisor</span> · Diego (administrador)</li>
<li><span class="font-mono font-semibold">recepcion</span> · Luis (recepción)</li>
<li><span class="font-mono font-semibold">maria</span> · María (recepción)</li>
<li><span class="font-mono font-semibold">noche</span> · Carlos turno noche (recepción)</li>
</ul>
</div>
<p class="text-xs text-center mt-2 text-slate-500">Eliminar está desactivado en el demo. <a class="text-[#00A86B] font-semibold hover:underline" target="_blank" rel="noopener" href="https://wa.me/59163668487?text=Hola%2C%20vi%20el%20demo%20de%20Mi%20Hotel%20y%20me%20gust%C3%B3.">¿Te gustó? Escríbeme al WhatsApp +591 63668487</a></p>
</div>
@endsection
