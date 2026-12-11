@extends('layouts.app')

@section('titulo', 'Agenda de banho e tosa')

@section('conteudo')
    <p><a href="{{ route('agendamentos.create') }}">Novo agendamento</a></p>

    <form method="GET" action="{{ route('agendamentos.index') }}">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            @foreach ($nomesStatus as $valor => $nome)
                <option value="{{ $valor }}" @selected($status === $valor)>{{ $nome }}</option>
            @endforeach
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <ul>
        @forelse ($agendamentos as $agendamento)
            <li>
                <a href="{{ route('agendamentos.show', $agendamento->id) }}">{{ $agendamento->pet->nome }}</a>
                — {{ $agendamento->bancada->nome }}
                — {{ $agendamento->inicio->format('d/m/Y H:i') }}
                — {{ $nomesStatus[$agendamento->status] }}
                — R$ {{ number_format((float) $agendamento->valor_total, 2, ',', '.') }}
            </li>
        @empty
            <li>Nenhum agendamento encontrado.</li>
        @endforelse
    </ul>

    {{ $agendamentos->links() }}
@endsection
