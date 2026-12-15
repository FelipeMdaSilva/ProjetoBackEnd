@extends('layouts.app')

@section('titulo', 'Novo tutor')

@section('conteudo')
    <form method="POST" action="{{ route('tutores.store') }}">
        @csrf

        @include('tutores.campos')

        <div class="record-actions">
            <button type="submit">Cadastrar</button>
            <a class="button button-secondary" href="{{ route('tutores.index') }}">Cancelar</a>
        </div>
    </form>
@endsection
