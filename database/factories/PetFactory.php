<?php

namespace Database\Factories;

use App\Models\Pet;
use App\Models\Tutor;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Pet> */
class PetFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tutor_id' => Tutor::factory(),
            'nome' => fake()->randomElement(['Mel', 'Pipoca', 'Toby', 'Luna']),
            'especie' => 'Cão',
            'raca' => 'SRD',
            'porte' => 'medio',
        ];
    }
}
