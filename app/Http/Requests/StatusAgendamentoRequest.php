<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StatusAgendamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['status' => 'required|in:confirmado,concluido,cancelado'];
    }

    public function messages(): array
    {
        return ['status.*' => 'Selecione um status válido.'];
    }
}
