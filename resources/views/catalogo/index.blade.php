@extends('layouts.app')

@section('titulo', 'Produtos e serviços')

@section('conteudo')
    <p><a href="{{ route('catalogo.create') }}">Novo item</a></p>

    <form method="GET" action="{{ route('catalogo.index') }}">
        <label for="tipo">Tipo</label>
        <select id="tipo" name="tipo">
            <option value="">Todos</option>
            <option value="produto" @selected($tipo === 'produto')>Produto</option>
            <option value="servico" @selected($tipo === 'servico')>Serviço</option>
        </select>

        <label for="categoria">Categoria</label>
        <select id="categoria" name="categoria">
            <option value="">Todas</option>
            @foreach ($categorias as $opcao)
                <option value="{{ $opcao }}" @selected($categoria === $opcao)>{{ $opcao }}</option>
            @endforeach
        </select>

        <label for="ordem">Ordenar por</label>
        <select id="ordem" name="ordem">
            <option value="">Nome</option>
            <option value="menor_preco" @selected($ordem === 'menor_preco')>Menor preço</option>
            <option value="maior_preco" @selected($ordem === 'maior_preco')>Maior preço</option>
        </select>

        <button type="submit">Filtrar</button>
        <a href="{{ route('catalogo.index') }}">Limpar filtros</a>
    </form>

    <ul>
        @forelse ($itens as $item)
            <li>
                <strong>{{ $item->nome }}</strong>
                — {{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }}
                — {{ $item->categoria }}
                — R$ {{ number_format((float) $item->preco, 2, ',', '.') }}
                — {{ ucfirst($item->status) }}
                <a href="{{ route('catalogo.show', $item->id) }}">Detalhes</a>
                <a href="{{ route('catalogo.edit', $item->id) }}">Editar</a>
            </li>
        @empty
            <li>Nenhum item encontrado.</li>
        @endforelse
    </ul>

    {{ $itens->links() }}
@endsection
