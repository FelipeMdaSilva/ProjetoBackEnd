<?php

namespace App\Http\Controllers;

use App\Http\Requests\TutorRequest;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim($request->string('busca')->toString());
        $consulta = Tutor::query();

        if ($busca !== '') {
            $consulta->whereLike('nome', "%{$busca}%");
        }

        $tutores = $consulta->orderBy('nome')->orderBy('id')->paginate(10)->withQueryString();

        return view('tutores.index', [
            'tutores' => $tutores,
            'busca' => $busca,
        ]);
    }

    public function create(): View
    {
        return view('tutores.create');
    }

    public function store(TutorRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        Tutor::create($dados);

        return redirect()->route('tutores.index')->with('sucesso', 'Tutor cadastrado com sucesso.');
    }

    public function show(int $id): View
    {
        $tutor = Tutor::with('pets')->findOrFail($id);

        return view('tutores.show', ['tutor' => $tutor]);
    }

    public function edit(int $id): View
    {
        $tutor = Tutor::findOrFail($id);

        return view('tutores.edit', [
            'tutor' => $tutor,
        ]);
    }

    public function update(TutorRequest $request, int $id): RedirectResponse
    {
        $tutor = Tutor::findOrFail($id);
        $tutor->update($request->validated());

        return redirect()->route('tutores.show', $id)->with('sucesso', 'Tutor atualizado com sucesso.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $tutor = Tutor::findOrFail($id);

        if ($tutor->pets()->exists()) {
            return redirect()->route('tutores.show', $id)
                ->with('erro', 'Transfira ou exclua os pets vinculados antes de excluir o tutor.');
        }

        $tutor->delete();

        return redirect()->route('tutores.index')->with('sucesso', 'Tutor excluído com sucesso.');
    }
}
