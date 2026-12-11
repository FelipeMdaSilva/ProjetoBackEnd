<?php

namespace Database\Factories;

use App\Models\ItemCatalogo;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ItemCatalogo> */
class ItemCatalogoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement(['Ração', 'Shampoo', 'Escova']),
            'descricao' => fake()->sentence(),
            'tipo' => 'produto',
            'categoria' => fake()->randomElement(['Alimentação', 'Higiene', 'Acessórios']),
            'preco' => fake()->randomFloat(2, 10, 100),
            'status' => 'ativo',
            'duracao_minutos' => null,
            'estoque' => fake()->numberBetween(0, 30),
        ];
    }

    public function servico(): static
    {
        return $this->state(fn () => [
            'nome' => fake()->randomElement(['Banho', 'Tosa higiênica', 'Hidratação']),
            'tipo' => 'servico',
            'categoria' => 'Estética',
            'duracao_minutos' => fake()->numberBetween(20, 90),
            'estoque' => null,
        ]);
    }
}
