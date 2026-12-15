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
        @error('status')
            <p class="notice notice-error" role="alert">{{ $message }}</p>
        @enderror
        <div class="listing-header">
            <div>
                <h2 id="list-title">Agendamentos</h2>
                <p>{{ $agendamentos->total() }} {{ $agendamentos->total() === 1 ? 'atendimento encontrado' : 'atendimentos encontrados' }}</p>
            </div>
        </div>

        <form class="filters filters-card" method="GET" action="{{ route('agendamentos.index') }}">
            @if (array_key_exists($status, $nomesStatus))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div>
                <label for="busca">Pet ou tutor</label>
                <input type="search" id="busca" name="busca" value="{{ $busca }}" maxlength="120">
                @error('busca') <p role="alert">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="data">Data do atendimento</label>
                <input type="date" id="data" name="data" value="{{ $data }}">
                @error('data') <p role="alert">{{ $message }}</p> @enderror
            </div>
            <button class="button button-secondary" type="submit">Buscar</button>
        </form>

        <nav class="status-filters" aria-label="Filtrar agendamentos por status">
            <a href="{{ route('agendamentos.index', request()->only(['busca', 'data'])) }}"
               @if (!array_key_exists($status, $nomesStatus)) aria-current="page" @endif>Todos</a>
            @foreach ($nomesStatus as $valor => $nome)
                <a href="{{ route('agendamentos.index', ['status' => $valor] + request()->only(['busca', 'data'])) }}" data-status="{{ $valor }}"
                   @if ($status === $valor) aria-current="page" @endif>{{ $nome }}</a>
            @endforeach
        </nav>

        @forelse ($agendamentosPorDia as $data => $atendimentos)
            @php($dia = $atendimentos->first()->inicio)
            <section class="agenda-day" aria-labelledby="dia-{{ $data }}">
                <h3 id="dia-{{ $data }}">
                    @if ($data === $hoje->toDateString())
                        Hoje <span>· {{ $dia->format('d/m/Y') }}</span>
                    @elseif ($data === $amanha->toDateString())
                        Amanhã <span>· {{ $dia->format('d/m/Y') }}</span>
                    @else
                        {{ $dia->locale('pt_BR')->translatedFormat('l') }} <span>· {{ $dia->format('d/m/Y') }}</span>
                    @endif
                </h3>
                <ul class="record-list">
                    @foreach ($atendimentos as $agendamento)
                        <li class="record appointment">
                            <time class="time-tile" datetime="{{ $agendamento->inicio->toIso8601String() }}">{{ $agendamento->inicio->format('H:i') }}</time>
                            <div class="record-main">
                                <strong>{{ $agendamento->pet->nome }}</strong>
                                <span>{{ $agendamento->pet->tutor->nome }} · {{ $agendamento->bancada->nome }}</span>
                            </div>
                            <span class="badge" data-status="{{ $agendamento->status }}">{{ $nomesStatus[$agendamento->status] }}</span>
                            <strong class="price">R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}</strong>
                            @if (in_array($agendamento->status, ['pendente', 'confirmado'], true))
                                <form method="POST" action="{{ route('agendamentos.update', ['agendamento' => $agendamento->id] + request()->only(['status', 'busca', 'data', 'page'])) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="voltar_agenda" value="1">
                                    <input type="hidden" name="status" value="{{ $agendamento->status === 'pendente' ? 'confirmado' : 'concluido' }}">
                                    <button type="submit">{{ $agendamento->status === 'pendente' ? 'Confirmar' : 'Concluir' }}</button>
                                </form>
                            @endif
                            <a class="button button-secondary" href="{{ route('agendamentos.show', $agendamento->id) }}"
                               aria-label="Ver agendamento de {{ $agendamento->pet->nome }}">Ver detalhes <span aria-hidden="true">→</span></a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="empty-state">
                <p>Nenhum agendamento encontrado.</p>
                @if ($status !== '' || $busca !== '' || $data !== '')
                    <a href="{{ route('agendamentos.index') }}">Limpar filtros</a>
                @endif
            </div>
        @endforelse

        {{ $agendamentos->links('layouts.pagination') }}
    </section>
@endsection
