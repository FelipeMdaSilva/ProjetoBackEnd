@extends('layouts.app')

@section('titulo', 'Detalhes do pet')

@section('conteudo')
    <dl class="record-details two-columns">
        <div>
            <dt>Nome</dt>
            <dd>{{ $pet->nome }}</dd>
        </div>
        <div>
            <dt>Espécie</dt>
            <dd>{{ $pet->especie }}</dd>
        </div>
        <div>
            <dt>Raça</dt>
            <dd>{{ $pet->raca }}</dd>
        </div>
        <div>
            <dt>Porte</dt>
            <dd>{{ $pet->porte === 'medio' ? 'médio' : $pet->porte }}</dd>
        </div>
        <div class="full-detail">
            <dt>Tutor</dt>
            <dd><a class="related-link" href="{{ route('tutores.show', $pet->tutor->id) }}">{{ $pet->tutor->nome }} <span aria-hidden="true">→</span></a></dd>
        </div>
    </dl>

    <div class="record-actions">
        <a class="button" href="{{ route('pets.edit', $pet->id) }}">Editar</a>
        <a class="button button-secondary" href="{{ route('pets.index') }}">Voltar para a lista</a>
        <form method="POST" action="{{ route('pets.destroy', $pet->id) }}"
              onsubmit="return confirm('Excluir este pet?')">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </div>
@endsection
