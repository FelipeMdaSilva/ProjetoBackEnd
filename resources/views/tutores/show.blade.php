@extends('layouts.app')

@section('titulo', 'Detalhes do tutor')

@section('conteudo')
    <dl class="record-details two-columns">
        <div>
            <dt>Nome</dt>
            <dd>{{ $tutor->nome }}</dd>
        </div>
        <div>
            <dt>Telefone</dt>
            <dd>{{ $tutor->telefone }}</dd>
        </div>
    </dl>

    <h2>Pets do tutor</h2>
    <ul class="related-list">
        @forelse ($tutor->pets as $pet)
            <li><a class="related-link" href="{{ route('pets.show', $pet->id) }}">{{ $pet->nome }} <span aria-hidden="true">→</span></a></li>
        @empty
            <li>Nenhum pet vinculado.</li>
        @endforelse
    </ul>

    <div class="record-actions">
        <a class="button" href="{{ route('tutores.edit', $tutor->id) }}">Editar</a>
        <a class="button button-secondary" href="{{ route('tutores.index') }}">Voltar para a lista</a>
        <form method="POST" action="{{ route('tutores.destroy', $tutor->id) }}"
              onsubmit="return confirm('Excluir este tutor?')">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </div>
@endsection
