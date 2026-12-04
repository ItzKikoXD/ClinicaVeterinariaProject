@extends('layouts.app')
@section('title', 'Pedir uma consulta')

@section('content')
<section class="page-hero">
    <span class="eyebrow">CUIDAMOS DE TODA A FAMÍLIA</span>
    <h1>Peça a sua <em>consulta.</em></h1>
    <p>Indique a data e a hora que prefere. A clínica entrará em contacto para confirmar a disponibilidade.</p>
</section>

<section class="appointment-layout section">
    <div class="appointment-intro">
        <span class="eyebrow">MARCAÇÃO VETERCARE</span>
        <h2>Um primeiro passo para cuidar <em>melhor.</em></h2>
        <p>Este formulário regista um pedido de marcação, não uma consulta confirmada. A nossa equipa confirma consigo por telefone ou email.</p>
        <div class="appointment-note"><span>✳</span><p><strong>Precisa de ajuda?</strong><br>Ligue-nos para <a href="tel:+351291000100">+351 291 000 100</a>.</p></div>
    </div>

    <form class="appointment-form" method="POST" action="{{ route('area.consultas.store') }}">
        @csrf
        <span class="eyebrow">DADOS DO TUTOR</span>
        @if($errors->any())
            <div class="notice error">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
        @endif
        @if(session('success'))<div class="notice success">{{ session('success') }}</div>@endif

        <div class="two-fields">
            <label>Nome<input name="nome_tutor" value="{{ old('nome_tutor', auth()->user()->name) }}" required minlength="2" maxlength="100" autocomplete="name">@error('nome_tutor')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Telefone<input type="tel" name="telefone" value="{{ old('telefone') }}" required minlength="6" maxlength="30" autocomplete="tel">@error('telefone')<small class="field-error">{{ $message }}</small>@enderror</label>
        </div>
        <label>Email<input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="190" autocomplete="email">@error('email')<small class="field-error">{{ $message }}</small>@enderror</label>

        <span class="eyebrow form-eyebrow">SOBRE O ANIMAL</span>
        <div class="two-fields">
            <label>Nome do animal<input name="nome_animal" value="{{ old('nome_animal') }}" required maxlength="100">@error('nome_animal')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Tipo de animal<select name="tipo_animal" required><option value="">Seleciona</option>@foreach(['Cão', 'Gato', 'Outro'] as $tipo)<option value="{{ $tipo }}" @selected(old('tipo_animal') === $tipo)>{{ $tipo }}</option>@endforeach</select>@error('tipo_animal')<small class="field-error">{{ $message }}</small>@enderror</label>
        </div>

        <span class="eyebrow form-eyebrow">CONSULTA PRETENDIDA</span>
        <label>Especialidade<select id="especialidade_id" name="especialidade_id" required><option value="">Seleciona uma especialidade</option>@foreach($especialidades as $especialidade)<option value="{{ $especialidade->id }}" @selected((string)old('especialidade_id', request('especialidade_id')) === (string)$especialidade->id)>{{ $especialidade->nome }}</option>@endforeach</select>@error('especialidade_id')<small class="field-error">{{ $message }}</small>@enderror</label>
        <label>Veterinário preferido <span class="optional-label">(opcional)</span><select id="veterinario_id" name="veterinario_id"><option value="">Sem preferência</option>@foreach($veterinarios as $veterinario)<option value="{{ $veterinario->id }}" data-especialidade="{{ $veterinario->especialidade_id }}" @selected((string)old('veterinario_id', request('veterinario_id')) === (string)$veterinario->id)>{{ $veterinario->nome }} · {{ $veterinario->especialidade->nome }}</option>@endforeach</select>@error('veterinario_id')<small class="field-error">{{ $message }}</small>@enderror</label>
        <div class="two-fields">
            <label>Data pretendida<input type="date" name="data_preferida" value="{{ old('data_preferida') }}" min="{{ now()->toDateString() }}" required>@error('data_preferida')<small class="field-error">{{ $message }}</small>@enderror</label>
            <label>Hora pretendida<input type="time" name="hora_preferida" value="{{ old('hora_preferida') }}" required>@error('hora_preferida')<small class="field-error">{{ $message }}</small>@enderror</label>
        </div>
        <label>Informação adicional <span class="optional-label">(opcional)</span><textarea name="mensagem" rows="4" maxlength="1500" placeholder="Conte-nos se há algo que devamos saber.">{{ old('mensagem') }}</textarea>@error('mensagem')<small class="field-error">{{ $message }}</small>@enderror</label>
        <button class="button button-dark" type="submit">Enviar pedido <span>↗</span></button>
        <p class="form-note">O pedido fica pendente até a clínica confirmar a disponibilidade.</p>
    </form>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const specialty = document.getElementById('especialidade_id');
    const vet = document.getElementById('veterinario_id');
    const filterVets = () => {
        const selectedSpecialty = specialty.value;
        for (const option of vet.options) {
            if (!option.value) continue;
            option.hidden = Boolean(selectedSpecialty && option.dataset.especialidade !== selectedSpecialty);
            if (option.hidden && option.selected) vet.value = '';
        }
    };
    specialty.addEventListener('change', filterVets);
    filterVets();
});
</script>
@endpush
