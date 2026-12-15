@extends('layouts.app')

@section('titulo', 'Editar tutor')

@section('conteudo')
    <form method="POST" action="{{ route('tutores.update', $tutor->id) }}">
        @csrf
        @method('PUT')

        @include('tutores.campos')

        <div class="record-actions">
            <button type="submit">Salvar alterações</button>
            <a class="button button-secondary" href="{{ route('tutores.show', $tutor->id) }}">Cancelar</a>
        </div>
    </form>
@endsection
