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
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AgendamentoController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $filtros = $request->validate([
            'busca' => ['nullable', 'string', 'max:120'],
            'data' => ['nullable', 'date_format:Y-m-d'],
        ], [
            'busca.string' => 'Informe um nome para buscar.',
            'busca.max' => 'A busca pode ter até 120 caracteres.',
            'data.date_format' => 'Informe uma data válida.',
        ]);
        $busca = $filtros['busca'] ?? '';
        $data = $filtros['data'] ?? '';
        $consulta = Agendamento::with(['pet.tutor', 'bancada']);

        if ($busca !== '') {
            $consulta->whereHas('pet', fn (Builder $pet) => $pet->where(
                fn (Builder $nomes) => $nomes->whereLike('nome', '%'.$busca.'%')
                    ->orWhereHas('tutor', fn (Builder $tutor) => $tutor->whereLike('nome', '%'.$busca.'%'))
            ));
        }

        if ($data !== '') {
            $inicioDoDia = Carbon::createFromFormat('!Y-m-d', $data);
            $consulta->where('inicio', '>=', $inicioDoDia)
                ->where('inicio', '<', $inicioDoDia->copy()->addDay());
        }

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
            'busca' => $busca,
            'data' => $data,
        ]);
    }

    public function horariosOcupados(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'bancada_id' => ['required', 'integer', 'exists:bancadas,id'],
            'data' => ['required', 'date_format:Y-m-d'],
        ], [
            'bancada_id.*' => 'Selecione uma bancada disponível.',
            'data.*' => 'Informe uma data válida.',
        ]);

        $dia = Carbon::createFromFormat('!Y-m-d', $dados['data']);
        $horarios = Agendamento::query()
            ->where('bancada_id', $dados['bancada_id'])
            ->where('status', '!=', 'cancelado')
            ->where('inicio', '<', $dia->copy()->addDay())
            ->where('fim', '>', $dia)
            ->orderBy('inicio')
            ->get(['inicio', 'fim'])
            ->map(fn (Agendamento $agendamento) => [
                'inicio' => $agendamento->inicio->format('d/m H:i'),
                'fim' => $agendamento->fim->format('d/m H:i'),
            ]);

        return response()->json(['horarios' => $horarios]);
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

    public function destroy(Agendamento $agendamento): RedirectResponse
    {
        // A chave estrangeira apaga em cascata apenas os itens desta reserva.
        $agendamento->delete();

        return redirect()->route('agendamentos.index')
            ->with('sucesso', 'Agendamento excluído com sucesso.');
    }
}
