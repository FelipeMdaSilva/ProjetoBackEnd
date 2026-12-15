@extends('layouts.app')

@section('titulo', 'Detalhes do item')

@section('conteudo')
    <dl class="record-details">
        <div>
            <dt>Nome</dt>
            <dd>{{ $item->nome }}</dd>
        </div>
        <div>
            <dt>Tipo</dt>
            <dd>{{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }}</dd>
        </div>
        <div>
            <dt>Categoria</dt>
            <dd>{{ $item->categoria }}</dd>
        </div>
        <div>
            <dt>Preço</dt>
            <dd>R$ {{ number_format((float) $item->preco, 2, ',', '.') }}</dd>
        </div>
        <div>
            <dt>Status</dt>
            <dd><span class="badge" data-status="{{ $item->status }}">{{ ucfirst($item->status) }}</span></dd>
        </div>
        @if ($item->tipo === 'produto')
            <div>
                <dt>Estoque</dt>
                <dd>{{ $item->estoque }}</dd>
            </div>
        @else
            <div>
                <dt>Duração</dt>
                <dd>{{ $item->duracao_minutos }} minutos</dd>
            </div>
        @endif
        <div class="full-detail">
            <dt>Descrição</dt>
            <dd>{{ $item->descricao }}</dd>
        </div>
    </dl>

    <div class="record-actions">
        <a class="button" href="{{ route('catalogo.edit', $item->id) }}">Editar</a>
        <a class="button button-secondary" href="{{ route('catalogo.index') }}">Voltar para a lista</a>
        <form method="POST" action="{{ route('catalogo.destroy', $item->id) }}"
              onsubmit="return confirm('Excluir este item?')">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </div>
@endsection
