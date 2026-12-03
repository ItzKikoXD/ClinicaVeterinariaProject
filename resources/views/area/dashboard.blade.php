@extends('layouts.app')
@section('title', 'Área reservada')

@section('content')
<section class="page-hero">
    <span class="eyebrow">ÁREA RESERVADA · {{ auth()->user()->role === 'admin' ? 'ADMINISTRAÇÃO' : 'CONTA PESSOAL' }}</span>
    <h1>Olá, <em>{{ auth()->user()->name }}.</em></h1>
    <p>Bem-vindo à sua área VetCare.</p>
</section>

<section class="section dashboard-section">
    <div class="dashboard-stats">
        <article><span>PROFISSIONAIS</span><strong>{{ $totalVeterinarios }}</strong><a href="{{ route('veterinarios.index') }}">Ver equipa ↗</a></article>
        <article><span>ESPECIALIDADES</span><strong>{{ $totalEspecialidades }}</strong><a href="{{ route('especialidades.index') }}">Ver especialidades ↗</a></article>
        @if(auth()->user()->role === 'admin')
            <article><span>PEDIDOS PENDENTES</span><strong>{{ $pedidosPendentes }}</strong><a href="{{ route('area.consultas.index') }}">Gerir pedidos ↗</a></article>
        @endif
    </div>

    @if(auth()->user()->role === 'admin')
        <div class="admin-panel">
            <span class="eyebrow">GESTÃO DA CLÍNICA</span>
            <h2>Gerir conteúdos e consultas</h2>
            <p>Cria e atualiza os perfis e as especialidades, e acompanha os pedidos de consulta enviados pelos visitantes.</p>
            <div class="hero-actions">
                <a class="button button-dark" href="{{ route('area.veterinarios.create') }}">+ Adicionar veterinário</a>
                <a class="button button-outline" href="{{ route('area.especialidades.create') }}">+ Adicionar especialidade</a>
                <a class="button button-outline" href="{{ route('area.consultas.index') }}">Ver pedidos de consulta</a>
            </div>
        </div>
    @else
        <div class="admin-panel">
            <span class="eyebrow">A SUA CONTA</span>
            <h2>Obrigado por estar connosco.</h2>
            <p>Consulte as especialidades e conheça os profissionais que cuidam dos seus animais.</p>
            <a class="button button-dark" href="{{ route('consultas.create') }}">Pedir uma consulta ↗</a>
        </div>
    @endif
</section>
@endsection
