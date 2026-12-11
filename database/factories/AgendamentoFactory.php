<?php

namespace Database\Factories;

use App\Models\Agendamento;
use App\Models\Bancada;
use App\Models\ItemCatalogo;
use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Agendamento> */
class AgendamentoFactory extends Factory
{
    public function definition(): array
    {
        $inicio = now()->addDays(2)->setTime(10, 0);

        return [
            'pet_id' => Pet::factory(),
            'bancada_id' => Bancada::factory(),
            'inicio' => $inicio,
            'fim' => $inicio->copy()->addMinutes(40),
            'status' => 'pendente',
            'valor_total' => '45.00',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Agendamento $agendamento): void {
            $servico = ItemCatalogo::firstOrCreate(['nome' => 'Banho', 'tipo' => 'servico'], [
                'descricao' => 'Banho básico com secagem e escovação.',
                'categoria' => 'Estética',
                'preco' => '45.00',
                'status' => 'ativo',
                'duracao_minutos' => 40,
            ]);

            $agendamento->itens()->create([
                'item_catalogo_id' => $servico->id,
                'nome' => $servico->nome,
                'tipo' => $servico->tipo,
                'preco_unitario' => $agendamento->valor_total,
                'duracao_minutos' => 40,
            ]);
        });
    }
}
