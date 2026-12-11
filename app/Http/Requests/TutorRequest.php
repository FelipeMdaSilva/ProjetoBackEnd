<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TutorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:120',
            'telefone' => ['bail', 'required', 'string', 'max:20', 'regex:/\A(?:\+?55[ -]?)?(?:\([1-9][0-9]\)|[1-9][0-9])[ -]?[0-9]{4,5}[ -]?[0-9]{4}\z/'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Preencha o campo :attribute.',
            'string' => 'O campo :attribute deve ser um texto.',
            'telefone.regex' => 'Informe um telefone com DDD e 8 ou 9 dígitos, como (11) 98765-4321.',
            'max' => 'O campo :attribute deve ter até :max caracteres.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'telefone' => 'telefone',
        ];
    }
}
