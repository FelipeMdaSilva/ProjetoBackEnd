@extends('layouts.app')

@section('titulo', 'Agenda de banho e tosa')

@section('cabecalho')
    <header class="page-heading heading-with-action agenda-heading">
        <div>
            <h1>Agenda de banho e tosa</h1>
            <p>Consulte os atendimentos e reserve novos horários.</p>
        </div>
        <a class="button button-primary" href="{{ route('agendamentos.create') }}">
            <span aria-hidden="true">+</span> Novo agendamento
        </a>
    </header>
@endsection

@section('conteudo')
    <section class="listing" aria-labelledby="list-title">
        <div class="listing-header">
            <div>
                <h2 id="list-title">Agendamentos</h2>
                <p>{{ $agendamentos->total() }} {{ $agendamentos->total() === 1 ? 'atendimento encontrado' : 'atendimentos encontrados' }}</p>
            </div>

        </div>

        <nav class="status-filters" aria-label="Filtrar agendamentos por status">
            <a href="{{ route('agendamentos.index') }}"
               @if (!array_key_exists($status, $nomesStatus)) aria-current="page" @endif>Todos</a>
            @foreach ($nomesStatus as $valor => $nome)
                <a href="{{ route('agendamentos.index', ['status' => $valor]) }}" data-status="{{ $valor }}"
                   @if ($status === $valor) aria-current="page" @endif>{{ $nome }}</a>
            @endforeach
        </nav>

        <ul class="record-list">
            @forelse ($agendamentos as $agendamento)
                <li class="record appointment">
                    <div class="date-tile" aria-hidden="true">
                        <strong>{{ $agendamento->inicio->format('d') }}</strong>
                        <span>{{ $agendamento->inicio->locale('pt_BR')->translatedFormat('M') }}</span>
                    </div>
                    <div class="record-main">
                        <strong>{{ $agendamento->pet->nome }}</strong>
                        <span>{{ $agendamento->bancada->nome }} <span aria-hidden="true">·</span>
                            <time datetime="{{ $agendamento->inicio->toIso8601String() }}">{{ $agendamento->inicio->format('d/m/Y') }} às {{ $agendamento->inicio->format('H:i') }}</time>
                        </span>
                    </div>
                    <span class="badge" data-status="{{ $agendamento->status }}">{{ $nomesStatus[$agendamento->status] }}</span>
                    <strong class="price">R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</strong>
                    <a class="button button-secondary" href="{{ route('agendamentos.show', $agendamento->id) }}"
                       aria-label="Ver agendamento de {{ $agendamento->pet->nome }}">Ver detalhes <span aria-hidden="true">→</span></a>
                </li>
            @empty
                <li class="empty-state">
                    Nenhum agendamento encontrado.
                    @if ($status !== '')
                        <a href="{{ route('agendamentos.index') }}">Limpar filtro</a>
                    @endif
                </li>
            @endforelse
        </ul>

        {{ $agendamentos->links('layouts.pagination') }}
    </section>
@endsection
