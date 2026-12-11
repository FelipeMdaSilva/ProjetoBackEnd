<?php

namespace App\Http\Controllers;

use App\Http\Requests\PetRequest;
use App\Models\Pet;
use App\Models\Tutor;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim($request->string('busca')->toString());
        $consulta = Pet::with('tutor');

        if ($busca !== '') {
            $consulta->whereLike('nome', "%{$busca}%");
        }

        $pets = $consulta->orderBy('nome')->orderBy('id')->paginate(10)->withQueryString();

        return view('pets.index', [
            'pets' => $pets,
            'busca' => $busca,
        ]);
    }

    public function create(): View
    {
        return view('pets.create', [
            'tutores' => Tutor::orderBy('nome')->get(),
        ]);
    }

    public function store(PetRequest $request): RedirectResponse
    {
        $dados = $request->validated();
        Pet::create($dados);

        return redirect()->route('pets.index')->with('sucesso', 'Pet cadastrado com sucesso.');
    }

    public function show(int $id): View
    {
        $pet = Pet::with('tutor')->findOrFail($id);

        return view('pets.show', ['pet' => $pet]);
    }

    public function edit(int $id): View
    {
        $pet = Pet::findOrFail($id);

        return view('pets.edit', [
            'pet' => $pet,
            'tutores' => Tutor::orderBy('nome')->get(),
        ]);
    }

    public function update(PetRequest $request, int $id): RedirectResponse
    {
        $pet = Pet::findOrFail($id);
        $pet->update($request->validated());

        return redirect()->route('pets.show', $id)->with('sucesso', 'Pet atualizado com sucesso.');
    }

    public function destroy(int $id): RedirectResponse
    {
        return DB::transaction(function () use ($id): RedirectResponse {
            $pet = Pet::query()->lockForUpdate()->findOrFail($id);

            if ($pet->agendamentos()->exists()) {
                return redirect()->route('pets.show', $id)
                    ->with('erro', 'Este pet tem agendamentos no histórico e não pode ser excluído.');
            }

            $pet->delete();

            return redirect()->route('pets.index')->with('sucesso', 'Pet excluído com sucesso.');
        });
    }
}
