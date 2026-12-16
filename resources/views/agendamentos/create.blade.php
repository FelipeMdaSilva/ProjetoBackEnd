@extends('layouts.app')

@section('titulo', 'Novo agendamento')

@section('conteudo')
    @if ($pets->isEmpty())
        <p>Antes de agendar, <a href="{{ route('pets.create') }}">cadastre um pet</a>.</p>
    @endif

    @if (!$itens->contains('tipo', 'servico'))
        <p>Antes de agendar, <a href="{{ route('catalogo.create') }}">cadastre um serviço ativo</a>.</p>
    @endif

    <form class="booking-form" method="POST" action="{{ route('agendamentos.store') }}">
        @csrf

        <section class="booking-step" aria-labelledby="dados-atendimento">
            <h2 id="dados-atendimento"><span class="step-number" aria-hidden="true">1</span> Dados do atendimento</h2>
            <p>Selecione o pet, a bancada e o horário de início.</p>
            <div class="booking-fields">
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
            </div>
            <section class="booking-availability" aria-labelledby="horarios-ocupados"
                     data-url="{{ route('agendamentos.horarios-ocupados') }}">
                <div aria-live="polite">
                    <div class="availability-heading">
                        <h3 id="horarios-ocupados">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>
                            </svg>
                            Horários ocupados
                        </h3>
                        <span id="dia-bancada"></span>
                    </div>
                    <p id="mensagem-horarios">Escolha uma bancada e uma data para consultar.</p>
                    <ul id="lista-horarios" hidden></ul>
                    <p id="aviso-conflito" hidden></p>
                </div>
            </section>
        </section>

        <div class="booking-selection">
            <aside class="booking-summary" aria-labelledby="resumo-atendimento">
                <h2 id="resumo-atendimento">Estimativa</h2>
                <dl aria-live="polite" aria-atomic="true">
                    <div><dt>Total</dt><dd id="total-estimado">R$ 0,00</dd></div>
                    <div><dt>Duração dos serviços</dt><dd id="duracao-estimada">0 min</dd></div>
                </dl>
            </aside>

            <section class="booking-step" id="itens-agendamento" aria-labelledby="escolha-itens">
                <h2 id="escolha-itens"><span class="step-number" aria-hidden="true">2</span> Itens do atendimento</h2>

                @foreach (['servico' => 'Serviços', 'produto' => 'Produtos'] as $tipo => $grupo)
                    @if ($itens->contains('tipo', $tipo))
                        <fieldset>
                            <legend>{{ $grupo }}</legend>
                            <p>{{ $tipo === 'servico' ? 'Selecione pelo menos um serviço.' : 'Adicione produtos, se precisar.' }}</p>
                            @foreach ($itens->where('tipo', $tipo) as $item)
                                <label>
                                    <input type="checkbox" name="itens[]" value="{{ $item->id }}"
                                           data-preco="{{ $item->preco }}" data-duracao="{{ $item->duracao_minutos ?? 0 }}"
                                           @checked(in_array($item->id, (array) old('itens', [])))>
                                    <span>
                                        <strong>{{ $item->nome }}</strong>
                                        <small>
                                            R$ {{ number_format((float) $item->preco, 2, ',', '.') }}
                                            @if ($tipo === 'servico') · {{ $item->duracao_minutos }} min @endif
                                        </small>
                                    </span>
                                </label>
                            @endforeach
                        </fieldset>
                    @endif
                @endforeach

                @error('itens')
                    <p role="alert">{{ $message }}</p>
                @enderror
                @foreach ($errors->get('itens.*') as $mensagens)
                    <p role="alert">{{ $mensagens[0] }}</p>
                @endforeach
            </section>
        </div>

        <div class="booking-actions">
            <button type="submit" @disabled($pets->isEmpty() || !$itens->contains('tipo', 'servico'))>Agendar</button>
            <a class="button button-secondary" href="{{ route('agendamentos.index') }}">Voltar para a agenda</a>
        </div>
    </form>

    <script src="{{ asset('patinhas/horarios-ocupados.js') }}?v={{ md5_file(public_path('patinhas/horarios-ocupados.js')) }}" defer></script>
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
