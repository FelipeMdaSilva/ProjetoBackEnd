<?php

namespace App\Http\Controllers;

use App\Http\Requests\ItemCatalogoRequest;
use App\Models\ItemCatalogo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItemCatalogoController extends Controller
{
    public function index(Request $request): View
    {
        $tipo = $request->string('tipo')->toString();
        $categoria = $request->string('categoria')->toString();
        $ordem = $request->string('ordem')->toString();
        $status = $request->string('status')->toString();
        $consulta = ItemCatalogo::query();

        if (in_array($tipo, ['produto', 'servico'], true)) {
            $consulta->where('tipo', $tipo);
        }

        if (in_array($status, ['ativo', 'inativo'], true)) {
            $consulta->where('status', $status);
        }

        if ($categoria !== '') {
            $consulta->where('categoria', $categoria);
        }

        if ($ordem === 'menor_preco') {
            $consulta->orderBy('preco');
        }

        if ($ordem === 'maior_preco') {
            $consulta->orderByDesc('preco');
        }

        $itens = $consulta->orderBy('nome')->orderBy('id')->paginate(10)->withQueryString();

        return view('catalogo.index', [
            'itens' => $itens,
            'categorias' => ItemCatalogo::query()->distinct()->orderBy('categoria')->pluck('categoria'),
            'tipo' => $tipo,
            'categoria' => $categoria,
            'ordem' => $ordem,
            'status' => $status,
        ]);
    }

    public function create(): View
    {
        return view('catalogo.create');
    }

    public function store(ItemCatalogoRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        ItemCatalogo::create($dados);

        return redirect()->route('catalogo.index')->with('sucesso', 'Item cadastrado com sucesso.');
    }

    public function show(int $id): View
    {
        $item = ItemCatalogo::findOrFail($id);

        return view('catalogo.show', ['item' => $item]);
    }

    public function edit(int $id): View
    {
        $item = ItemCatalogo::findOrFail($id);

        return view('catalogo.edit', ['item' => $item]);
    }

    public function update(ItemCatalogoRequest $request, int $id): RedirectResponse
    {
        $item = ItemCatalogo::findOrFail($id);
        $dados = $request->validated();
        $dados += ['duracao_minutos' => null, 'estoque' => null];
        $item->update($dados);

        return redirect()->route('catalogo.show', $id)->with('sucesso', 'Item atualizado com sucesso.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = ItemCatalogo::findOrFail($id);
        $item->delete();

        return redirect()->route('catalogo.index')->with('sucesso', 'Item excluído com sucesso.');
    }
}
