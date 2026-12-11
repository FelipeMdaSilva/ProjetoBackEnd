@extends('layouts.app')

@section('titulo', 'Pets')

@section('conteudo')
    <p><a href="{{ route('pets.create') }}">Novo pet</a></p>

    <form method="GET" action="{{ route('pets.index') }}">
        <label for="busca">Buscar por nome</label>
        <input id="busca" name="busca" value="{{ $busca }}">
        <button type="submit">Buscar</button>
    </form>

    <ul>
        @forelse ($pets as $pet)
            <li>
                {{ $pet->nome }} — {{ $pet->tutor->nome }}
                <a href="{{ route('pets.show', $pet->id) }}">Detalhes</a>
                <a href="{{ route('pets.edit', $pet->id) }}">Editar</a>
            </li>
        @empty
            <li>Nenhum pet encontrado.</li>
        @endforelse
    </ul>

    {{ $pets->links() }}
@endsection
