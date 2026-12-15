<?php

namespace App\Services;

use App\Models\Agendamento;
use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Pet;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CriarAgendamento
{
    /** O painel e a API usam a mesma transação para salvar a reserva e seus itens juntos. */
    public function executar(array $dados): Agendamento
    {
        return DB::transaction(function () use ($dados): Agendamento {
            // A bancada é bloqueada durante a verificação para evitar reservas simultâneas.
            $bancada = Bancada::query()->lockForUpdate()->find($dados['bancada_id']);
            if ($bancada === null) {
                throw ValidationException::withMessages(['bancada_id' => 'Selecione outra bancada.']);
            }

            $pet = Pet::query()->lockForUpdate()->find($dados['pet_id']);
            if ($pet === null) {
                throw ValidationException::withMessages(['pet_id' => 'O pet selecionado não está mais disponível.']);
            }

            $inicio = Carbon::createFromFormat('!Y-m-d\TH:i', $dados['inicio']);
            if ($inicio->lte(now())) {
                throw ValidationException::withMessages(['inicio' => 'Escolha uma data e hora futuras.']);
            }

            $itens = ItemCatalogo::query()
                ->whereKey($dados['itens'])
                ->where('status', 'ativo')
                ->orderBy('id')
                ->sharedLock()
                ->get();

            if ($itens->count() !== count($dados['itens'])) {
                throw ValidationException::withMessages(['itens' => 'Selecione somente itens ativos do catálogo.']);
            }

            $duracao = $itens->where('tipo', 'servico')->sum('duracao_minutos');
            if ($duracao < 1) {
                throw ValidationException::withMessages(['itens' => 'Selecione pelo menos um serviço.']);
            }

            if ($duracao > 1440) {
                throw ValidationException::withMessages(['itens' => 'Os serviços juntos devem durar no máximo 24 horas.']);
            }

            $fim = $inicio->copy()->addMinutes($duracao);
            $conflito = Agendamento::query()
                ->where('status', '!=', 'cancelado')
                ->where('inicio', '<', $fim)
                ->where('fim', '>', $inicio)
                ->where(function ($consulta) use ($bancada, $pet): void {
                    $consulta->where('bancada_id', $bancada->id)->orWhere('pet_id', $pet->id);
                })
                ->exists();

            // Basta que o pet ou a bancada já esteja ocupado em parte do intervalo para impedir a reserva.
            if ($conflito) {
                throw ValidationException::withMessages([
                    'inicio' => 'A bancada ou o pet já tem um atendimento nesse intervalo.',
                ]);
            }

            $totalCentavos = 0;
            $itensAgendamento = [];

            foreach ($itens as $item) {
                $totalCentavos += (int) str_replace('.', '', $item->preco);
                $itensAgendamento[] = [
                    'item_catalogo_id' => $item->id,
                    'nome' => $item->nome,
                    'tipo' => $item->tipo,
                    'preco_unitario' => $item->preco,
                    'duracao_minutos' => $item->duracao_minutos,
                ];
            }

            // Todos os itens entram no preço, mas apenas os serviços aumentam a duração.
            $agendamento = Agendamento::create([
                'pet_id' => $pet->id,
                'bancada_id' => $bancada->id,
                'inicio' => $inicio,
                'fim' => $fim,
                'status' => 'pendente',
                'valor_total' => number_format($totalCentavos / 100, 2, '.', ''),
            ]);

            $agendamento->itens()->createMany($itensAgendamento);

            return $agendamento;
        });
    }
}
