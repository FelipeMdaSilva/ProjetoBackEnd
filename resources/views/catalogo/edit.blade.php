@extends('layouts.app')

@section('titulo', 'Editar item')

@section('conteudo')
    <form method="POST" action="{{ route('catalogo.update', $item->id) }}">
        @csrf
        @method('PUT')

        @include('catalogo.campos')

        <button type="submit">Salvar alterações</button>
        <a href="{{ route('catalogo.show', $item->id) }}">Cancelar</a>
    </form>
@endsection
