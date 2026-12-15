@extends('layouts.app')

@section('titulo', 'Editar item')

@section('conteudo')
    <form method="POST" action="{{ route('catalogo.update', $item->id) }}">
        @csrf
        @method('PUT')

        @include('catalogo.campos')

        <div class="record-actions">
            <button type="submit">Salvar alterações</button>
            <a class="button button-secondary" href="{{ route('catalogo.show', $item->id) }}">Cancelar</a>
        </div>
    </form>
@endsection
