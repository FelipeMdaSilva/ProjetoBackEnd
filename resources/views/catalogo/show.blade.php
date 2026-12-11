@extends('layouts.app')

@section('titulo', 'Detalhes do item')

@section('conteudo')
    <p><strong>Nome</strong> {{ $item->nome }}</p>
    <p><strong>Descrição</strong> {{ $item->descricao }}</p>
    <p><strong>Tipo</strong> {{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }}</p>
    <p><strong>Categoria</strong> {{ $item->categoria }}</p>
    <p><strong>Preço</strong> R$ {{ number_format((float) $item->preco, 2, ',', '.') }}</p>
    <p><strong>Status</strong> {{ ucfirst($item->status) }}</p>

    @if ($item->tipo === 'produto')
        <p><strong>Estoque</strong> {{ $item->estoque }}</p>
    @else
        <p><strong>Duração</strong> {{ $item->duracao_minutos }} minutos</p>
    @endif

    <p>
        <a href="{{ route('catalogo.edit', $item->id) }}">Editar</a>
        <a href="{{ route('catalogo.index') }}">Voltar para a lista</a>
    </p>

    <form method="POST" action="{{ route('catalogo.destroy', $item->id) }}"
          onsubmit="return confirm('Excluir este item?')">
        @csrf
        @method('DELETE')

        <button type="submit">Excluir</button>
    </form>
@endsection
