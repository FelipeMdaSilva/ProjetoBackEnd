@extends('layouts.app')

@section('titulo', 'Pets')

@section('cabecalho')
    <div class="page-heading heading-with-action">
        <div>
            <h1>Pets</h1>
            <p>Consulte os pets cadastrados e seus tutores.</p>
        </div>
        <a class="button button-primary" href="{{ route('pets.create') }}"><span aria-hidden="true">+</span> Novo pet</a>
    </div>
@endsection

@section('conteudo')
    <form class="filters filters-card" method="GET" action="{{ route('pets.index') }}">
        <div>
            <label for="busca">Buscar por nome</label>
            <input id="busca" name="busca" value="{{ $busca }}">
        </div>

        <button class="button button-secondary" type="submit">Buscar</button>
    </form>

    <ul class="record-list">
        @forelse ($pets as $pet)
            <li class="record directory-record">
                <div class="record-main"><strong>{{ $pet->nome }}</strong><span>Tutor: {{ $pet->tutor->nome }}</span></div>
                <a class="button button-secondary" href="{{ route('pets.show', $pet->id) }}">Ver detalhes <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="{{ route('pets.edit', $pet->id) }}">Editar</a>
            </li>
        @empty
            <li class="empty-state">Nenhum pet encontrado.</li>
        @endforelse
    </ul>

    {{ $pets->links('layouts.pagination') }}
@endsection
