<?php

namespace Database\Factories;

use App\Models\Bancada;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Bancada> */
class BancadaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->unique()->bothify('Bancada de teste ##??'),
        ];
    }
}
