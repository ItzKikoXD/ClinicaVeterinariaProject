@extends('layouts.app')
@section('title', 'Especialidades')

@section('content')
<section class="page-hero">
    <span class="eyebrow">CUIDADOS PARA CADA NECESSIDADE</span>
    <h1>As nossas <em>especialidades.</em></h1>
    <p>Conhecimento, prevenção e atenção em cada consulta.</p>
</section>

<section class="section list-section">
    <div class="section-heading">
        <div>
            <span class="eyebrow">A CLÍNICA</span>
            <h2>Como podemos <em>ajudar?</em></h2>
        </div>
        @auth
            @if(auth()->user()->role === 'admin')
                <a class="button button-dark" href="{{ route('area.especialidades.create') }}">+ Nova especialidade</a>
            @endif
        @endauth
    </div>

    <div class="specialty-grid">
        @foreach($especialidades as $i => $especialidade)
            <article class="specialty-card specialty-{{ $i % 4 }}">
                <a class="specialty-card-link" href="{{ route('especialidades.show', $especialidade) }}">
                    <span class="card-index">0{{ $i + 1 }}</span>
                    <span class="specialty-icon">{{ ['✳', '⌁', '◌', '✧'][$i % 4] }}</span>
                    <h3>{{ $especialidade->nome }}</h3>
                    <p>{{ Str::limit($especialidade->descricao, 140) }}</p>
                    <span class="card-link">{{ $especialidade->veterinarios_count }} profissionais <b>↗</b></span>
                </a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="admin-inline">
                            <a href="{{ route('area.especialidades.edit', $especialidade) }}">Editar</a>
                            <form method="POST" action="{{ route('area.especialidades.destroy', $especialidade) }}" onsubmit="return confirm('Eliminar esta especialidade?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        </div>
                    @endif
                @endauth
            </article>
        @endforeach
    </div>

    <div class="pagination-wrap">{{ $especialidades->links() }}</div>
</section>
@endsection
