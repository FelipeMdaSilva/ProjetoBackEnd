@extends('layouts.app')

@section('titulo', 'Detalhes do agendamento')

@section('conteudo')
    <p><strong>Pet</strong> {{ $agendamento->pet->nome }}</p>
    <p><strong>Tutor</strong> {{ $agendamento->pet->tutor->nome }}</p>
    <p><strong>Bancada</strong> {{ $agendamento->bancada->nome }}</p>
    <p><strong>Início</strong> {{ $agendamento->inicio->format('d/m/Y H:i') }}</p>
    <p><strong>Fim</strong> {{ $agendamento->fim->format('d/m/Y H:i') }}</p>
    <p><strong>Status</strong> {{ $nomesStatus[$agendamento->status] }}</p>

    <h2>Itens</h2>
    <ul>
        @foreach ($agendamento->itens as $item)
            <li>
                {{ $item->nome }} — R$ {{ number_format((float) $item->preco_unitario, 2, ',', '.') }}
                @if ($item->tipo === 'servico')
                    — {{ $item->duracao_minutos }} min
                @endif
            </li>
        @endforeach
    </ul>

    <p><strong>Total</strong> R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</p>

    <div class="booking-actions">
        @if ($agendamento->proximosStatus() !== [])
            <a class="button button-primary" href="{{ route('agendamentos.edit', $agendamento->id) }}">Alterar status ou cancelar</a>
        @endif
        <a class="button button-secondary" href="{{ route('agendamentos.index') }}">Voltar para a agenda</a>
    </div>
@endsection
