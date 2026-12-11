<?php

namespace App\Http\Controllers;

use App\Http\Requests\AgendamentoRequest;
use App\Http\Requests\StatusAgendamentoRequest;
use App\Models\Agendamento;
use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Pet;
use App\Services\CriarAgendamento;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AgendamentoController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $consulta = Agendamento::with(['pet', 'bancada']);

        if (array_key_exists($status, Agendamento::STATUS)) {
            $consulta->where('status', $status);
        }

        $hoje = today();
        $agendamentos = $consulta
            ->orderByRaw('case when inicio >= ? then 0 else 1 end', [$hoje])
            ->orderByRaw('case when inicio >= ? then inicio end asc', [$hoje])
            ->orderByRaw('case when inicio < ? then inicio end desc', [$hoje])
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('agendamentos.index', [
            'agendamentos' => $agendamentos,
            'agendamentosPorDia' => $agendamentos->getCollection()->groupBy(fn (Agendamento $agendamento) => $agendamento->inicio->toDateString()),
            'hoje' => $hoje,
            'amanha' => $hoje->copy()->addDay(),
            'status' => $status,
            'nomesStatus' => Agendamento::STATUS,
        ]);
    }

    public function create(): View
    {
        return view('agendamentos.create', [
            'pets' => Pet::with('tutor')->orderBy('nome')->get(),
            'bancadas' => Bancada::orderBy('nome')->get(),
            'itens' => ItemCatalogo::where('status', 'ativo')->orderBy('tipo')->orderBy('nome')->get(),
        ]);
    }

    public function store(AgendamentoRequest $request, CriarAgendamento $servico): RedirectResponse
    {
        $agendamento = $servico->executar($request->validated());

        return redirect()->route('agendamentos.show', $agendamento->id)
            ->with('sucesso', 'Agendamento cadastrado com sucesso.');
    }

    public function show(int $id): View
    {
        return view('agendamentos.show', [
            'agendamento' => Agendamento::with(['pet.tutor', 'bancada', 'itens'])->findOrFail($id),
            'nomesStatus' => Agendamento::STATUS,
        ]);
    }

    public function edit(int $id): View
    {
        return view('agendamentos.edit', [
            'agendamento' => Agendamento::with('pet')->findOrFail($id),
            'nomesStatus' => Agendamento::STATUS,
        ]);
    }

    public function update(StatusAgendamentoRequest $request, int $id): RedirectResponse
    {
        $status = $request->validated('status');

        DB::transaction(function () use ($id, $status): void {
            $agendamento = Agendamento::query()->lockForUpdate()->findOrFail($id);

            if (! in_array($status, $agendamento->proximosStatus(), true)) {
                throw ValidationException::withMessages(['status' => 'Esse agendamento não pode mudar para o status escolhido.']);
            }

            $agendamento->update(['status' => $status]);
        });

        $destino = $request->boolean('voltar_agenda')
            ? redirect()->route('agendamentos.index', array_intersect_key($request->query(), array_flip(['status', 'busca', 'data', 'page'])))
            : redirect()->route('agendamentos.show', $id);

        return $destino->with('sucesso', 'Status atualizado com sucesso.');
    }
}
