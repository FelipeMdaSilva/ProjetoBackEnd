<?php

namespace Database\Seeders;

use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Tutor;
use App\Services\CriarAgendamento;
use Illuminate\Database\Seeder;
use Illuminate\Validation\ValidationException;

class AgendamentoSeeder extends Seeder
{
    public function run(CriarAgendamento $servico): void
    {
        $amanha = now()->addDay()->startOfDay();
        $bancadas = Bancada::pluck('id', 'nome');
        $exemplos = [
            ['Mariana Alves', 'Luna', 'Cão', 'Shih-tzu', 'pequeno', 1, 9, 'confirmado', ['Banho', 'Tosa higiênica', 'Shampoo neutro']],
            ['Lucas Dias', 'Toby', 'Cão', 'Beagle', 'medio', 2, 9, 'confirmado', ['Banho', 'Corte de unhas']],
            ['Clara Castro', 'Mel', 'Cão', 'Poodle', 'pequeno', 1, 11, 'pendente', ['Tosa na tesoura', 'Hidratação']],
            ['Ana Reis', 'Pipoca', 'Gato', 'SRD', 'pequeno', 2, 13, 'pendente', ['Corte de unhas', 'Areia sanitária para gatos']],
            ['Mateus Carvalho', 'Bento', 'Cão', 'Golden Retriever', 'grande', 1, 14, 'confirmado', ['Banho', 'Desembolo de pelos', 'Guia de passeio']],
            ['Beatriz Lima', 'Nina', 'Gato', 'Persa', 'pequeno', 2, 16, 'pendente', ['Desembolo de pelos', 'Escova para pets']],
        ];

        foreach ($exemplos as $indice => [$responsavel, $nome, $especie, $raca, $porte, $bancada, $hora, $status, $itens]) {
            $tutor = Tutor::firstOrCreate(['nome' => $responsavel, 'telefone' => '(11) 90000-000'.$indice]);
            $pet = $tutor->pets()->firstOrCreate(['nome' => $nome], compact('especie', 'raca', 'porte'));

            // Preserva a reserva mesmo se a equipe já mudou o status ou cancelou o atendimento.
            if ($pet->agendamentos()->exists()) {
                continue;
            }

            $ids = ItemCatalogo::whereIn('nome', $itens)->where('status', 'ativo')->pluck('id');
            if ($ids->count() !== count($itens)) {
                continue;
            }

            try {
                $reserva = $servico->executar([
                    'pet_id' => $pet->id,
                    'bancada_id' => $bancadas['Bancada '.$bancada],
                    'inicio' => $amanha->copy()->setHour($hora)->format('Y-m-d\TH:i'),
                    'itens' => $ids->all(),
                ]);
                $reserva->update(['status' => $status]);
            } catch (ValidationException $erro) {
                $this->command?->warn($nome.' — '.collect($erro->errors())->flatten()->first());
            }
        }
    }
}
