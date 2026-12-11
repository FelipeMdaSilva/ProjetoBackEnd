@extends('layouts.app')

@section('titulo', 'Editar pet')

@section('conteudo')
    <form method="POST" action="{{ route('pets.update', $pet->id) }}">
        @csrf
        @method('PUT')

        @include('pets.campos')

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('pets.show', $pet->id) }}">Cancelar</a>
    </form>
@endsection
