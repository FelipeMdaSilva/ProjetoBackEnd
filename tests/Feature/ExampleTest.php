<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_pagina_inicial_encaminha_para_a_agenda(): void
    {
        $this->get('/')->assertRedirect('/agendamentos');
    }
}
