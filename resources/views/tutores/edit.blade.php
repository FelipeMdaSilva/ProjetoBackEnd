@extends('layouts.app')

@section('titulo', 'Editar tutor')

@section('conteudo')
    <form method="POST" action="{{ route('tutores.update', $tutor->id) }}">
        @csrf
        @method('PUT')

        @include('tutores.campos')

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('tutores.show', $tutor->id) }}">Cancelar</a>
    </form>
@endsection
