@extends('layouts.app')

@section('titulo', 'Novo agendamento')

@section('conteudo')
    @if ($pets->isEmpty())
        <p>Antes de agendar, <a href="{{ route('pets.create') }}">cadastre um pet</a>.</p>
    @endif

    @if (!$itens->contains('tipo', 'servico'))
        <p>Antes de agendar, <a href="{{ route('catalogo.create') }}">cadastre um serviço ativo</a>.</p>
    @endif

    <form method="POST" action="{{ route('agendamentos.store') }}">
        @csrf

        <p>
            <label for="pet_id">Pet</label>
            <select id="pet_id" name="pet_id">
                <option value="">Selecione um pet</option>
                @foreach ($pets as $pet)
                    <option value="{{ $pet->id }}" @selected(old('pet_id') == $pet->id)>
                        {{ $pet->nome }} — {{ $pet->tutor->nome }}
                    </option>
                @endforeach
            </select>
            @error('pet_id')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="bancada_id">Bancada</label>
            <select id="bancada_id" name="bancada_id">
                <option value="">Selecione uma bancada</option>
                @foreach ($bancadas as $bancada)
                    <option value="{{ $bancada->id }}" @selected(old('bancada_id') == $bancada->id)>
                        {{ $bancada->nome }}
                    </option>
                @endforeach
            </select>
            @error('bancada_id')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="inicio">Data e hora (São Paulo)</label>
            <input type="datetime-local" id="inicio" name="inicio" value="{{ old('inicio') }}">
            @error('inicio')
                <span role="alert">{{ $message }}</span>
            @enderror
        </p>

        <fieldset id="itens-agendamento">
            <legend>Itens do catálogo</legend>
            <p>Escolha pelo menos um serviço. Produtos são opcionais.</p>

            @foreach ($itens as $item)
                <label>
                    <input type="checkbox" name="itens[]" value="{{ $item->id }}"
                           data-preco="{{ $item->preco }}" data-duracao="{{ $item->duracao_minutos ?? 0 }}"
                           @checked(in_array($item->id, (array) old('itens', [])))>
                    {{ $item->nome }} ({{ $item->tipo === 'servico' ? 'serviço' : 'produto' }})
                    — R$ {{ number_format((float) $item->preco, 2, ',', '.') }}
                    @if ($item->tipo === 'servico')
                        — {{ $item->duracao_minutos }} min
                    @endif
                </label>
                <br>
            @endforeach

            @error('itens')
                <p role="alert">{{ $message }}</p>
            @enderror
            @foreach ($errors->get('itens.*') as $mensagens)
                <p role="alert">{{ $mensagens[0] }}</p>
            @endforeach
        </fieldset>

        <p aria-live="polite">Total estimado <strong id="total-estimado">R$ 0,00</strong> — <span id="duracao-estimada">0 min</span></p>
        <button type="submit" @disabled($pets->isEmpty() || !$itens->contains('tipo', 'servico'))>Agendar</button>
        <a href="{{ route('agendamentos.index') }}">Voltar</a>
    </form>

    <script>
        const campoItens = document.getElementById('itens-agendamento');
        const moeda = new Intl.NumberFormat('pt-BR', { style: 'currency', currency: 'BRL' });

        function atualizarEstimativa() {
            let total = 0;
            let duracao = 0;

            for (const item of campoItens.querySelectorAll('input:checked')) {
                total += Number(item.dataset.preco);
                duracao += Number(item.dataset.duracao);
            }

            document.getElementById('total-estimado').textContent = moeda.format(total);
            document.getElementById('duracao-estimada').textContent = duracao + ' min';
        }

        campoItens.addEventListener('change', atualizarEstimativa);
        atualizarEstimativa();
    </script>
@endsection
