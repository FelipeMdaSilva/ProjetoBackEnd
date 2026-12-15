@extends('layouts.app')

@section('titulo', 'Alterar status do agendamento')

@section('conteudo')
    <dl class="record-details two-columns">
        <div>
            <dt>Pet</dt>
            <dd>{{ $agendamento->pet->nome }}</dd>
        </div>
        <div>
            <dt>Status atual</dt>
            <dd><span class="badge" data-status="{{ $agendamento->status }}">{{ $nomesStatus[$agendamento->status] }}</span></dd>
        </div>
    </dl>

    @if ($agendamento->proximosStatus() !== [])
        <form id="status-form" method="POST" action="{{ route('agendamentos.update', $agendamento->id) }}">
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
        </form>
    @else
        <p>O status deste agendamento é definitivo.</p>
    @endif

    <div class="record-actions">
        @if ($agendamento->proximosStatus() !== [])
            <button type="submit" form="status-form">Salvar status</button>
        @endif
        <a class="button button-secondary" href="{{ route('agendamentos.show', $agendamento->id) }}">Voltar para os detalhes</a>
    </div>
@endsection
