@extends('layouts.app')

@section('titulo', 'Novo tutor')

@section('conteudo')
    <form method="POST" action="{{ route('tutores.store') }}">
        @csrf

        @include('tutores.campos')

        <button type="submit">Cadastrar</button>
        <a href="{{ route('tutores.index') }}">Cancelar</a>
    </form>
@endsection
