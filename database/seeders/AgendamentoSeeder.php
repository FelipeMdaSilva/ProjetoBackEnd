<?php

namespace Database\Seeders;

use App\Models\Agendamento;
use App\Models\Bancada;
use Illuminate\Database\Seeder;

class AgendamentoSeeder extends Seeder
{
    public function run(): void
    {
        $bancada = Bancada::where('nome', 'Bancada 1')->firstOrFail();

        if (! Agendamento::where('bancada_id', $bancada->id)->exists()) {
            Agendamento::factory()->for($bancada)->create();
        }
    }
}
