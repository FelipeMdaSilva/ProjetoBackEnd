<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AgendamentoRequest;
use App\Http\Resources\AgendamentoResource;
use App\Models\Agendamento;
use App\Services\CriarAgendamento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AgendamentoController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return AgendamentoResource::collection(
            Agendamento::with(['pet.tutor', 'bancada', 'itens'])->orderByDesc('inicio')->orderByDesc('id')->paginate(15)
        );
    }

    public function show(int $id): AgendamentoResource
    {
        return new AgendamentoResource(
            Agendamento::with(['pet.tutor', 'bancada', 'itens'])->findOrFail($id)
        );
    }

    public function store(AgendamentoRequest $request, CriarAgendamento $servico): JsonResponse
    {
        $agendamento = $servico->executar($request->validated());
        $agendamento->load(['pet.tutor', 'bancada', 'itens']);

        return (new AgendamentoResource($agendamento))->response()
            ->setStatusCode(201)
            ->header('Location', route('api.agendamentos.show', $agendamento->id));
    }
}
