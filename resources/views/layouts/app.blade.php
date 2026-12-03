<!doctype html>
<html lang="pt-PT">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Clínica veterinária') · VetCare</title>
    <meta name="description" content="Cuidados veterinários próximos, preventivos e especializados na VetCare.">
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/appointments.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
<div class="announcement">Cuidamos de quem faz parte da família <span>✳</span> Marque uma consulta: +351 291 000 100</div>
<header class="site-header"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">✳</span><span>vetcare<small>CLÍNICA VETERINÁRIA</small></span></a>
    <button class="menu-toggle" aria-label="Abrir menu" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
    <nav class="nav-links"><a href="{{ route('home') }}">Início</a><a href="{{ route('especialidades.index') }}">Especialidades</a><a href="{{ route('veterinarios.index') }}">A nossa equipa</a><a href="{{ route('area.consultas.create') }}">Marcar consulta</a><a href="{{ route('contactos.index') }}">Contactos</a>
        @auth<a class="nav-action" href="{{ route('area.dashboard') }}">Olá, {{ Str::before(auth()->user()->name, ' ') }}</a><form method="POST" action="{{ route('logout') }}" class="inline-form">@csrf<button class="nav-text-button">Sair</button></form>
        @else<a class="nav-login" href="{{ route('login') }}">Área reservada <span>↗</span></a>@endauth
    </nav>
</header>
@if($destaqueVeterinario ?? false)
<div class="spotlight"><span class="spotlight-icon">✦</span><span>Conheça a nossa equipa</span><a href="{{ route('veterinarios.show', $destaqueVeterinario) }}">{{ $destaqueVeterinario->nome }} · {{ $destaqueVeterinario->especialidade->nome }}</a><span class="spotlight-arrow">↗</span></div>
@endif
<main>@if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif @if(session('error'))<div class="notice error">{{ session('error') }}</div>@endif @yield('content')</main>
<footer class="site-footer"><div class="footer-main"><div class="footer-brand"><a class="brand brand-light" href="{{ route('home') }}"><span class="brand-mark">✳</span><span>vetcare<small>CLÍNICA VETERINÁRIA</small></span></a><p>Bem-estar animal, cuidado em cada detalhe.</p></div><div><h3>Explore</h3><a href="{{ route('especialidades.index') }}">Especialidades</a><a href="{{ route('veterinarios.index') }}">A nossa equipa</a><a href="{{ route('contactos.index') }}">Contactos</a></div><div><h3>Visite-nos</h3><p>Rua do Amparo, Funchal<br>Madeira, Portugal</p><p>+351 291 000 100<br>geral@vetcare.pt</p></div><div class="footer-hours"><h3>Horário</h3><p>Segunda a sexta<br>09:00 — 19:00</p><p>Sábado<br>09:00 — 13:00</p></div></div><div class="footer-bottom"><span>© {{ date('Y') }} VetCare Clínica Veterinária</span><span>Feito com cuidado, para eles. <b>♥</b></span></div></footer>
@stack('scripts')
</body></html>
