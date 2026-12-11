@extends('layouts.app')

@section('titulo', 'Tutores')

@section('cabecalho')
    <div class="page-heading heading-with-action">
        <div>
            <h1>Tutores</h1>
            <p>Encontre os responsáveis pelos pets cadastrados.</p>
        </div>
        <a class="button button-primary" href="{{ route('tutores.create') }}"><span aria-hidden="true">+</span> Novo tutor</a>
    </div>
@endsection

@section('conteudo')
    <form class="filters filters-card" method="GET" action="{{ route('tutores.index') }}">
        <div>
            <label for="busca">Buscar por nome</label>
            <input id="busca" name="busca" value="{{ $busca }}">
        </div>

        <button class="button button-secondary" type="submit">Buscar</button>
    </form>

    <ul class="record-list">
        @forelse ($tutores as $tutor)
            <li class="record directory-record">
                <div class="record-main"><strong>{{ $tutor->nome }}</strong><span>{{ $tutor->telefone }}</span></div>
                <a class="button button-secondary" href="{{ route('tutores.show', $tutor->id) }}">Ver detalhes <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="{{ route('tutores.edit', $tutor->id) }}">Editar</a>
            </li>
        @empty
            <li class="empty-state">Nenhum tutor encontrado.</li>
        @endforelse
    </ul>

    {{ $tutores->links('layouts.pagination') }}
@endsection
