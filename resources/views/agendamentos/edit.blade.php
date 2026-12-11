@extends('layouts.app')

@section('titulo', 'Alterar status do agendamento')

@section('conteudo')
    <p><strong>Pet</strong> {{ $agendamento->pet->nome }}</p>
    <p><strong>Status atual</strong> {{ $nomesStatus[$agendamento->status] }}</p>

    @if ($agendamento->proximosStatus() !== [])
        <form method="POST" action="{{ route('agendamentos.update', $agendamento->id) }}">
            @csrf
            @method('PATCH')

            <label for="status">Novo status</label>
            <select id="status" name="status">
                <option value="">Selecione</option>
                @foreach ($agendamento->proximosStatus() as $status)
                    <option value="{{ $status }}" @selected(old('status') === $status)>{{ $nomesStatus[$status] }}</option>
                @endforeach
            </select>

            @error('status')
                <p role="alert">{{ $message }}</p>
            @enderror

            <button type="submit">Salvar status</button>
        </form>
    @else
        <p>O status deste agendamento é definitivo.</p>
    @endif

    <a href="{{ route('agendamentos.show', $agendamento->id) }}">Voltar para os detalhes</a>
@endsection
