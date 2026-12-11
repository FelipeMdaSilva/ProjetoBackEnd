@extends('layouts.app')

@section('titulo', 'Tutores')

@section('conteudo')
    <p><a href="{{ route('tutores.create') }}">Novo tutor</a></p>

    <form method="GET" action="{{ route('tutores.index') }}">
        <label for="busca">Buscar por nome</label>
        <input id="busca" name="busca" value="{{ $busca }}">
        <button type="submit">Buscar</button>
    </form>

    <ul>
        @forelse ($tutores as $tutor)
            <li>
                {{ $tutor->nome }} — {{ $tutor->telefone }}
                <a href="{{ route('tutores.show', $tutor->id) }}">Detalhes</a>
                <a href="{{ route('tutores.edit', $tutor->id) }}">Editar</a>
            </li>
        @empty
            <li>Nenhum tutor encontrado.</li>
        @endforelse
    </ul>

    {{ $tutores->links() }}
@endsection
