@extends('layouts.app')
@section('title', 'Pedidos de consulta')

@section('content')
<section class="page-hero">
    <span class="eyebrow">ÁREA RESERVADA · ADMINISTRAÇÃO</span>
    <h1>Pedidos de <em>consulta.</em></h1>
    <p>Os pedidos ficam pendentes até confirmares a disponibilidade com o tutor.</p>
</section>

<section class="section list-section">
    <div class="section-heading">
        <div><span class="eyebrow">GESTÃO DA CLÍNICA</span><h2>Pedidos recebidos</h2></div>
        <a class="text-link" href="{{ route('area.dashboard') }}">← Voltar ao painel</a>
    </div>

    @if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif

    <div class="appointment-list">
        @forelse($pedidos as $pedido)
            <article class="appointment-card">
                <div class="appointment-card-heading">
                    <div><span class="eyebrow">{{ $pedido->data_preferida->format('d/m/Y') }} · {{ substr($pedido->hora_preferida, 0, 5) }}</span><h2>{{ $pedido->nome_animal }} <small>({{ $pedido->tipo_animal }})</small></h2></div>
                    <span class="status-pill status-{{ $pedido->estado }}">{{ ucfirst($pedido->estado) }}</span>
                </div>
                <div class="appointment-card-details">
                    <p><strong>Tutor:</strong> {{ $pedido->nome_tutor }} · <a href="mailto:{{ $pedido->email }}">{{ $pedido->email }}</a> · <a href="tel:{{ $pedido->telefone }}">{{ $pedido->telefone }}</a></p>
                    <p><strong>Especialidade:</strong> {{ $pedido->especialidade->nome }}@if($pedido->veterinario) · {{ $pedido->veterinario->nome }}@endif</p>
                    @if($pedido->mensagem)<p><strong>Nota:</strong> {{ $pedido->mensagem }}</p>@endif
                </div>
                <div class="appointment-card-actions">
                    <form method="POST" action="{{ route('area.consultas.update-status', $pedido) }}" class="status-form">
                        @csrf @method('PATCH')
                        <label class="sr-only" for="estado-{{ $pedido->id }}">Estado do pedido</label>
                        <select id="estado-{{ $pedido->id }}" name="estado">
                            <option value="pendente" @selected($pedido->estado === 'pendente')>Pendente</option>
                            <option value="confirmado" @selected($pedido->estado === 'confirmado')>Confirmado</option>
                            <option value="cancelado" @selected($pedido->estado === 'cancelado')>Cancelado</option>
                        </select>
                        <button class="button button-dark" type="submit">Atualizar estado</button>
                    </form>
                    <form method="POST" action="{{ route('area.consultas.destroy', $pedido) }}" onsubmit="return confirm('Eliminar este pedido de consulta?')">
                        @csrf @method('DELETE')
                        <button class="danger-button" type="submit">Eliminar pedido</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="empty-state"><span>✳</span><h3>Ainda não há pedidos.</h3><p>Os pedidos enviados através do formulário aparecerão aqui.</p></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $pedidos->links() }}</div>
</section>
@endsection
