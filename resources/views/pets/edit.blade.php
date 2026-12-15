@extends('layouts.app')

@section('titulo', 'Editar pet')

@section('conteudo')
    <form method="POST" action="{{ route('pets.update', $pet->id) }}">
        @csrf
        @method('PUT')

        @include('pets.campos')

        <div class="record-actions">
            <button type="submit">Salvar alterações</button>
            <a class="button button-secondary" href="{{ route('pets.show', $pet->id) }}">Cancelar</a>
        </div>
    </form>
@endsection
