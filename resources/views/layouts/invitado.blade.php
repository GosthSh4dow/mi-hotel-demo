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
body{font-family:Inter,system-ui,sans-serif;background:radial-gradient(900px 480px at 108% -8%,#D1FAE5 0%,transparent 60%),radial-gradient(700px 420px at -8% 108%,#ECFDF5 0%,transparent 60%),linear-gradient(150deg,#F0FDF7 0%,#ECFDF5 55%,#DFF7EA 100%)}
a:focus-visible,button:focus-visible,input:focus-visible{outline:3px solid #064E3B;outline-offset:2px;border-radius:8px}
::selection{background:#A7F3D0;color:#064E3B}
.burbuja{position:fixed;border-radius:9999px;filter:blur(52px);opacity:.55;pointer-events:none;animation:flotar 16s ease-in-out infinite alternate}
.burbuja-1{width:280px;height:280px;top:-70px;right:-40px;background:#6EE7B7}
.burbuja-2{width:240px;height:240px;bottom:-60px;left:-60px;background:#A7F3D0;animation-delay:-6s}
.burbuja-3{width:160px;height:160px;top:40%;left:-60px;background:#34D399;animation-delay:-3s;opacity:.35}
.entrada{animation:subir .5s cubic-bezier(.2,.8,.2,1) both}
input{transition:border-color .2s ease,box-shadow .2s ease,background-color .2s ease}
input:hover:not(:focus){border-color:#6EE7B7!important}
input:focus{outline:none!important;border-color:#059669!important;background:#fff!important;box-shadow:0 0 0 4px rgba(5,150,105,.14)!important}
input::placeholder{color:#94a3b8}
form button{transition:transform .2s ease,box-shadow .2s ease}
form button:hover{transform:translateY(-1px);box-shadow:0 14px 26px -16px rgba(6,78,59,.9)}
form button[class*="bg-[#064E3B]"]{background:linear-gradient(135deg,#064E3B 0%,#00A86B 100%)!important}
form button[class*="bg-[#064E3B]"]:hover{background:linear-gradient(135deg,#022C22 0%,#059669 100%)!important}
main .bg-white.rounded-xl{border-radius:1.15rem;border-color:#D1FAE5;background:rgba(255,255,255,.88);backdrop-filter:blur(14px);box-shadow:0 2px 4px rgba(6,78,59,.04),0 30px 60px -42px rgba(6,78,59,.55)}
@keyframes flotar{from{transform:translate3d(0,0,0) scale(1)}to{transform:translate3d(22px,-26px,0) scale(1.14)}}
@keyframes subir{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
@media (prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>
</head>
<body class="min-h-screen grid place-items-center px-4 py-8 relative overflow-hidden text-slate-800 antialiased">
@include('parciales.demo-cta')
<span class="burbuja burbuja-1" aria-hidden="true"></span>
<span class="burbuja burbuja-2" aria-hidden="true"></span>
<span class="burbuja burbuja-3" aria-hidden="true"></span>
<main class="relative z-10 w-full max-w-md entrada">
<header class="flex items-center justify-center gap-3 mb-6">
<span class="rounded-2xl overflow-hidden ring-1 ring-white shadow-xl shadow-emerald-900/20">@include('parciales.logo', ['tamano' => 'w-12 h-12'])</span>
<div><p class="font-semibold text-lg leading-none tracking-tight text-slate-900">Mi Hotel</p><p class="text-xs text-slate-500 mt-1">Demo · Bolivia</p></div>
</header>
@yield('contenido')
<p class="text-[11px] text-slate-500 text-center mt-5">Sistema de gestión hotelera · Mi Hotel · Demo multiusuario (admin + recepción)</p>
<p class="text-[12px] text-center mt-2"><a class="text-[#00A86B] font-semibold hover:underline" target="_blank" rel="noopener" href="https://wa.me/59163668487?text=Hola%2C%20vi%20el%20demo%20de%20Mi%20Hotel%20y%20me%20gust%C3%B3.%20Quiero%20un%20sistema%20para%20mi%20negocio.">¿Te gustó? Hacemos sistemas a medida → WhatsApp +591 63668487</a></p>
</main>
<script>lucide.createIcons();</script>
</body>
</html>
