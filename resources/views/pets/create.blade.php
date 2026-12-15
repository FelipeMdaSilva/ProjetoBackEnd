@extends('layouts.app')

@section('titulo', 'Novo pet')

@section('conteudo')
    @if ($tutores->isEmpty())
        <p>Cadastre um <a href="{{ route('tutores.create') }}">tutor</a> para vincular ao pet.</p>
    @endif

    <form method="POST" action="{{ route('pets.store') }}">
        @csrf

        @include('pets.campos')

        <div class="record-actions">
            <button type="submit" @disabled($tutores->isEmpty())>Cadastrar</button>
            <a class="button button-secondary" href="{{ route('pets.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
