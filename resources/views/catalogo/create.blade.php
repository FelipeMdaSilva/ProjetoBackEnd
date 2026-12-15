@extends('layouts.app')

@section('titulo', 'Novo item')

@section('conteudo')
    <form method="POST" action="{{ route('catalogo.store') }}">
        @csrf

        @include('catalogo.campos')

        <div class="record-actions">
            <button type="submit">Cadastrar</button>
            <a class="button button-secondary" href="{{ route('catalogo.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
