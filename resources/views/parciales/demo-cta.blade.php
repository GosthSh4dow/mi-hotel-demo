@php
$wa = config('demo.whatsapp', '59163668487');
$msg = urlencode(config('demo.mensaje', 'Hola, vi el demo del sistema hotelero y me gustó. Quiero uno para mi negocio.'));
$link = "https://wa.me/{$wa}?text={$msg}";
@endphp
{{-- Cinta superior demo --}}
<div class="bg-gradient-to-r from-[#064E3B] via-[#00A86B] to-[#059669] text-white text-center text-[12px] sm:text-[13px] px-3 py-2">
<span class="font-semibold">Modo demo</span> · Ningún usuario puede eliminar ·
<a href="{{ $link }}" target="_blank" rel="noopener" class="underline underline-offset-2 font-medium hover:text-emerald-100">¿Te gustó? Creamos sistemas a medida → WhatsApp {{ '+'.$wa }}</a>
</div>
{{-- Botón flotante WhatsApp --}}
<a href="{{ $link }}" target="_blank" rel="noopener" aria-label="Escríbenos por WhatsApp"
class="fixed bottom-20 md:bottom-6 right-4 z-40 grid place-items-center w-14 h-14 rounded-full bg-[#25D366] text-white shadow-xl shadow-green-600/40 hover:scale-105 transition">
<svg viewBox="0 0 24 24" class="w-7 h-7" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 2a8 8 0 1 1-4.1 14.9l-.3-.2-2.9.8.8-2.8-.2-.3A8 8 0 0 1 12 4Zm-3.2 4.1c-.2 0-.5 0-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.9 3 4.7 4.1 2.3.9 2.8.7 3.3.7.5-.1 1.6-.7 1.9-1.3.2-.6.2-1.1.2-1.2l-.4-.2-1.9-.9c-.2-.1-.4-.1-.6.1l-.9 1.1c-.2.2-.3.2-.6.1a7.6 7.6 0 0 1-2.2-1.4 8.2 8.2 0 0 1-1.5-1.9c-.2-.3 0-.4.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5L9.1 8.4c-.2-.3-.3-.3-.3-.3Z"/></svg>
</a>
{{-- Modal ¿Te gustó? una vez por sesión --}}
<div id="demo-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
<div class="absolute inset-0 bg-slate-900/50" onclick="cerrarDemoModal()"></div>
<div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center">
<p class="text-[11px] font-bold tracking-widest text-emerald-700">MODO DEMO · MI HOTEL</p>
<h2 class="text-lg font-semibold text-slate-900 mt-1">¿Te gustó este sistema?</h2>
<p class="text-sm text-slate-600 mt-2">Hacemos sistemas a medida: hoteles, restaurantes, tiendas, clínicas, colegios y más. Escríbenos y te cotizamos el tuyo.</p>
<a href="{{ $link }}" target="_blank" rel="noopener" class="mt-4 block w-full bg-[#25D366] text-white font-semibold rounded-xl py-3 hover:brightness-95">Hablar por WhatsApp</a>
<button onclick="cerrarDemoModal()" class="mt-2 w-full text-sm text-slate-500 py-2 hover:text-slate-800">Seguir explorando el demo</button>
</div>
</div>
<script>
function cerrarDemoModal(){var m=document.getElementById('demo-modal');if(m){m.classList.add('hidden');m.classList.remove('flex');try{sessionStorage.setItem('demo_modal_visto','1')}catch(e){}}}
(function(){try{if(sessionStorage.getItem('demo_modal_visto'))return;}catch(e){}setTimeout(function(){var m=document.getElementById('demo-modal');if(m){m.classList.remove('hidden');m.classList.add('flex');}},45000);})();
</script>
