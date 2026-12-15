<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** O pedido precisa de um pet e uma bancada existentes. CriarAgendamento verifica se ambos estão livres. */
    public function rules(): array
    {
        return [
            'pet_id' => 'required|integer|exists:pets,id',
            'bancada_id' => 'required|integer|exists:bancadas,id',
            'inicio' => 'required|date_format:Y-m-d\TH:i',
            'itens' => 'required|array|min:1|max:30',
            // O asterisco aplica as regras a cada ID. A regra distinct impede repetir o mesmo item.
            'itens.*' => 'required|integer|distinct',
        ];
    }

    public function messages(): array
    {
        return [
            'pet_id.*' => 'Selecione um pet cadastrado.',
            'bancada_id.*' => 'Selecione uma bancada disponível.',
            'inicio.required' => 'Informe a data e a hora do atendimento.',
            'inicio.date_format' => 'Informe uma data e uma hora válidas.',
            'itens.required' => 'Selecione pelo menos um serviço.',
            'itens.array' => 'Selecione itens válidos do catálogo.',
            'itens.min' => 'Selecione pelo menos um serviço.',
            'itens.max' => 'Selecione até 30 itens.',
            'itens.*.*' => 'Selecione cada item do catálogo somente uma vez.',
        ];
    }
}
