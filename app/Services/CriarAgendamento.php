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
        // Se alguma etapa falhar, a transação desfaz tudo, inclusive os itens da reserva.
        return DB::transaction(function () use ($dados): Agendamento {
            // Outra reserva da mesma bancada ou do mesmo pet precisa esperar esta transação terminar.
            $bancada = Bancada::lockForUpdate()->find($dados['bancada_id']);
            if ($bancada === null) {
                throw ValidationException::withMessages(['bancada_id' => 'Selecione outra bancada.']);
            }

            $pet = Pet::lockForUpdate()->find($dados['pet_id']);
            if ($pet === null) {
                throw ValidationException::withMessages(['pet_id' => 'O pet selecionado não está mais disponível.']);
            }

            $inicio = Carbon::createFromFormat('!Y-m-d\TH:i', $dados['inicio']);
            if ($inicio <= now()) {
                throw ValidationException::withMessages(['inicio' => 'Escolha uma data e hora futuras.']);
            }

            // O bloqueio compartilhado permite outras leituras, mas impede mudanças de preço ou status durante a reserva.
            $itens = ItemCatalogo::whereIn('id', $dados['itens'])
                ->where('status', 'ativo')
                ->orderBy('id')
                ->sharedLock()
                ->get();

            if ($itens->count() !== count($dados['itens'])) {
                throw ValidationException::withMessages(['itens' => 'Selecione somente itens ativos do catálogo.']);
            }

            $duracao = 0;
            $totalCentavos = 0;
            $itensAgendamento = [];

            foreach ($itens as $item) {
                // Produtos entram no total, mas só os serviços ocupam tempo na bancada.
                if ($item->tipo === 'servico') {
                    $duracao += $item->duracao_minutos;
                }

                // Somamos em centavos para evitar arredondamentos. Exemplo: 24.90 vira 2490.
                $totalCentavos += (int) str_replace('.', '', $item->preco);

                // Guardamos os dados da reserva para preservar o histórico se o catálogo mudar.
                $itensAgendamento[] = [
                    'item_catalogo_id' => $item->id,
                    'nome' => $item->nome,
                    'tipo' => $item->tipo,
                    'preco_unitario' => $item->preco,
                    'duracao_minutos' => $item->duracao_minutos,
                ];
            }

            if ($duracao < 1) {
                throw ValidationException::withMessages(['itens' => 'Selecione pelo menos um serviço.']);
            }

            if ($duracao > 24 * 60) {
                throw ValidationException::withMessages(['itens' => 'Os serviços juntos devem durar no máximo 24 horas.']);
            }

            $fim = $inicio->copy()->addMinutes($duracao);

            // Se um atendimento termina quando o outro começa, os horários não se sobrepõem.
            $conflito = Agendamento::where('status', '!=', 'cancelado')
                ->where('inicio', '<', $fim)
                ->where('fim', '>', $inicio)
                ->where(function ($consulta) use ($bancada, $pet): void {
                    // Agrupamos o OU para aplicar os filtros de horário e status aos dois casos.
                    $consulta->where('bancada_id', $bancada->id)
                        ->orWhere('pet_id', $pet->id);
                })
                ->exists();

            if ($conflito) {
                throw ValidationException::withMessages([
                    'inicio' => 'A bancada ou o pet já tem um atendimento nesse intervalo.',
                ]);
            }

            $agendamento = Agendamento::create([
                'pet_id' => $pet->id,
                'bancada_id' => $bancada->id,
                'inicio' => $inicio,
                'fim' => $fim,
                'status' => 'pendente',
                // Todos os itens entram no preço, mas apenas os serviços aumentam a duração.
                'valor_total' => number_format($totalCentavos / 100, 2, '.', ''),
            ]);

            // O relacionamento preenche o ID do agendamento em cada item salvo.
            $agendamento->itens()->createMany($itensAgendamento);

            return $agendamento;
        });
    }
}
