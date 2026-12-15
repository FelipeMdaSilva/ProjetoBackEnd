@extends('layouts.app')

@section('titulo', 'Detalhes do agendamento')

@section('conteudo')
    <dl class="booking-details">
        <div>
            <dt>Pet</dt>
            <dd>{{ $agendamento->pet->nome }}</dd>
        </div>
        <div>
            <dt>Tutor</dt>
            <dd>{{ $agendamento->pet->tutor->nome }}</dd>
        </div>
        <div>
            <dt>Bancada</dt>
            <dd>{{ $agendamento->bancada->nome }}</dd>
        </div>
        <div>
            <dt>Início</dt>
            <dd>{{ $agendamento->inicio->format('d/m/Y H:i') }}</dd>
        </div>
        <div>
            <dt>Fim</dt>
            <dd>{{ $agendamento->fim->format('d/m/Y H:i') }}</dd>
        </div>
        <div>
            <dt>Status</dt>
            <dd class="badge" data-status="{{ $agendamento->status }}">{{ $nomesStatus[$agendamento->status] }}</dd>
        </div>
    </dl>

    <h2>Itens do atendimento</h2>
    <ul class="booking-items">
        @foreach ($agendamento->itens as $item)
            <li>
                <span>
                    {{ $item->nome }}
                    @if ($item->tipo === 'servico')
                        <small>· {{ $item->duracao_minutos }} min</small>
                    @endif
                </span>
                <span>R$ {{ number_format((float) $item->preco_unitario, 2, ',', '.') }}</span>
            </li>
        @endforeach
    </ul>

    <p class="booking-total">
        <strong>Total</strong>
        <strong>R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</strong>
    </p>

    <div class="booking-actions">
        @if ($agendamento->proximosStatus() !== [])
            <a class="button button-primary" href="{{ route('agendamentos.edit', $agendamento->id) }}">Alterar status ou cancelar</a>
        @endif
        <a class="button button-secondary" href="{{ route('agendamentos.index') }}">Voltar para a agenda</a>
    </div>
@endsection
