@extends('layouts.app')

@section('titulo', 'Detalhes do pet')

@section('conteudo')
    <p><strong>Nome</strong> {{ $pet->nome }}</p>
    <p><strong>Espécie</strong> {{ $pet->especie }}</p>
    <p><strong>Raça</strong> {{ $pet->raca }}</p>
    <p><strong>Porte</strong> {{ $pet->porte === 'medio' ? 'médio' : $pet->porte }}</p>
    <p>
        <strong>Tutor</strong>
        <a href="{{ route('tutores.show', $pet->tutor->id) }}">{{ $pet->tutor->nome }}</a>
    </p>

    <p>
        <a href="{{ route('pets.edit', $pet->id) }}">Editar</a>
        <a href="{{ route('pets.index') }}">Voltar para a lista</a>
    </p>

    <form method="POST" action="{{ route('pets.destroy', $pet->id) }}"
          onsubmit="return confirm('Excluir este pet?')">
        @csrf
        @method('DELETE')
        <button type="submit">Excluir</button>
    </form>
@endsection
