<?php

namespace Database\Factories;

use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Tutor> */
class TutorFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nome' => fake()->name(),
            'telefone' => '(11) 9'.fake()->numerify('####-####'),
        ];
    }
}
