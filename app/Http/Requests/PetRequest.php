<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tutor_id' => 'required|integer|exists:tutores,id',
            'nome' => 'required|string|max:120',
            'especie' => 'required|string|max:50',
            'raca' => 'required|string|max:80',
            'porte' => 'required|in:pequeno,medio,grande',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Preencha o campo :attribute.',
            'string' => 'O campo :attribute deve ser um texto.',
            'max' => 'O campo :attribute deve ter até :max caracteres.',
            'tutor_id.integer' => 'Selecione um tutor válido.',
            'tutor_id.exists' => 'Selecione um tutor cadastrado.',
            'porte.in' => 'Selecione pequeno, médio ou grande.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tutor_id' => 'tutor',
            'nome' => 'nome',
            'especie' => 'espécie',
            'raca' => 'raça',
            'porte' => 'porte',
        ];
    }
}
