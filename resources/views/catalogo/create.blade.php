@extends('layouts.app')

@section('titulo', 'Novo item')

@section('conteudo')
    <form method="POST" action="{{ route('catalogo.store') }}">
        @csrf

        @include('catalogo.campos')

        <button type="submit">Cadastrar</button>
        <a href="{{ route('catalogo.index') }}">Cancelar</a>
    </form>
@endsection
