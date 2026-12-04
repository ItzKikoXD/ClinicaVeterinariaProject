@extends('layouts.app')
@section('title', 'Os meus pedidos')

@section('content')
<section class="page-hero">
    <span class="eyebrow">ÁREA RESERVADA · A MINHA CONTA</span>
    <h1>Os meus <em>pedidos.</em></h1>
    <p>Acompanha os pedidos de consulta enviados à clínica.</p>
</section>

<section class="section list-section">
    <div class="section-heading">
        <div><span class="eyebrow">HISTÓRICO PESSOAL</span><h2>As minhas consultas</h2></div>
        <a class="button button-dark" href="{{ route('area.consultas.create') }}">+ Pedir consulta</a>
    </div>

    @if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="notice error">{{ session('error') }}</div>@endif

    <div class="appointment-list">
        @forelse($pedidos as $pedido)
            <article class="appointment-card">
                <div class="appointment-card-heading">
                    <div><span class="eyebrow">{{ $pedido->data_preferida->format('d/m/Y') }} · {{ substr($pedido->hora_preferida, 0, 5) }}</span><h2>{{ $pedido->nome_animal }} <small>({{ $pedido->tipo_animal }})</small></h2></div>
                    <span class="status-pill status-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span>
                </div>
                <div class="appointment-card-details">
                    <p><strong>Especialidade:</strong> {{ $pedido->especialidade->nome }}@if($pedido->veterinario) · {{ $pedido->veterinario->nome }}@endif</p>
                    <p><strong>Data pedida:</strong> {{ $pedido->data_preferida->format('d/m/Y') }} às {{ substr($pedido->hora_preferida, 0, 5) }}</p>
                    @if($pedido->mensagem)<p><strong>Nota:</strong> {{ $pedido->mensagem }}</p>@endif
                </div>
                @if($pedido->estado === 'pendente')
                    <form method="POST" action="{{ route('area.consultas.cancel-mine', $pedido) }}" onsubmit="return confirm('Cancelar este pedido?')">
                        @csrf @method('PATCH')
                        <button class="danger-button" type="submit">Cancelar pedido</button>
                    </form>
                @endif
            </article>
        @empty
            <div class="empty-state"><span>✳</span><h3>Ainda não tens pedidos.</h3><p>Quando pedires uma consulta, poderás acompanhar o seu estado aqui.</p></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $pedidos->links() }}</div>
</section>
@endsection
