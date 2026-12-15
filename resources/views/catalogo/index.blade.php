@extends('layouts.app')

@section('titulo', 'Produtos e serviços')

@section('cabecalho')
    <div class="page-heading heading-with-action">
        <h1>Produtos e serviços</h1>
        <a class="button button-primary" href="{{ route('catalogo.create') }}"><span aria-hidden="true">+</span> Novo item</a>
    </div>
@endsection

@section('conteudo')
    <form class="filters filters-card" method="GET" action="{{ route('catalogo.index') }}">
        <div>
            <label for="tipo">Tipo</label>
            <select id="tipo" name="tipo">
                <option value="">Todos</option>
                <option value="produto" @selected($tipo === 'produto')>Produto</option>
                <option value="servico" @selected($tipo === 'servico')>Serviço</option>
            </select>
        </div>

        <div>
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria">
                <option value="">Todas</option>
                @foreach ($categorias as $opcao)
                    <option value="{{ $opcao }}" @selected($categoria === $opcao)>{{ $opcao }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="ordem">Ordenar por</label>
            <select id="ordem" name="ordem">
                <option value="">Nome</option>
                <option value="menor_preco" @selected($ordem === 'menor_preco')>Menor preço</option>
                <option value="maior_preco" @selected($ordem === 'maior_preco')>Maior preço</option>
            </select>
        </div>

        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <option value="ativo" @selected($status === 'ativo')>Ativo</option>
                <option value="inativo" @selected($status === 'inativo')>Inativo</option>
            </select>
        </div>

        <button class="button button-secondary" type="submit">Filtrar</button>
        <a href="{{ route('catalogo.index') }}">Limpar filtros</a>
    </form>

    <ul class="record-list">
        @forelse ($itens as $item)
            <li class="record directory-record">
                <div class="record-main">
                    <strong>{{ $item->nome }}</strong>
                    <span>{{ $item->tipo === 'servico' ? 'Serviço' : 'Produto' }} · {{ $item->categoria }}</span>
                </div>
                <span class="badge" data-status="{{ $item->status }}">{{ ucfirst($item->status) }}</span>
                <strong class="price">R$ {{ number_format((float) $item->preco, 2, ',', '.') }}</strong>
                <a class="button button-secondary" href="{{ route('catalogo.show', $item->id) }}">Ver detalhes <span aria-hidden="true">→</span></a>
                <a class="button button-secondary" href="{{ route('catalogo.edit', $item->id) }}">Editar</a>
            </li>
        @empty
            <li class="empty-state">Nenhum item encontrado.</li>
        @endforelse
    </ul>

    {{ $itens->links('layouts.pagination') }}
@endsection
