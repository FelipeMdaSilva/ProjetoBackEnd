@extends('layouts.app')

@section('titulo', 'Detalhes do tutor')

@section('conteudo')
    <p><strong>Nome</strong> {{ $tutor->nome }}</p>
    <p><strong>Telefone</strong> {{ $tutor->telefone }}</p>

    <h2>Pets do tutor</h2>
    <ul>
        @forelse ($tutor->pets as $pet)
            <li><a href="{{ route('pets.show', $pet->id) }}">{{ $pet->nome }}</a></li>
        @empty
            <li>Nenhum pet vinculado.</li>
        @endforelse
    </ul>

    <p>
        <a href="{{ route('tutores.edit', $tutor->id) }}">Editar</a>
        <a href="{{ route('tutores.index') }}">Voltar para a lista</a>
    </p>

    <form method="POST" action="{{ route('tutores.destroy', $tutor->id) }}"
          onsubmit="return confirm('Excluir este tutor?')">
        @csrf
        @method('DELETE')
        <button type="submit">Excluir</button>
    </form>
@endsection
