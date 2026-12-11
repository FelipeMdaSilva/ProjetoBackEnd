<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemCatalogoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => 'required|string|max:120',
            'descricao' => 'required|string|max:2000',
            'tipo' => 'required|in:produto,servico',
            'categoria' => 'required|string|max:80',
            'preco' => 'required|numeric|decimal:0,2|min:0.01|max:99999999.99',
            'status' => 'required|in:ativo,inativo',
            'duracao_minutos' => 'exclude_unless:tipo,servico|required|integer|min:1|max:2147483647',
            'estoque' => 'exclude_unless:tipo,produto|required|integer|min:0|max:2147483647',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Preencha o campo :attribute.',
            'string' => 'O campo :attribute deve ser um texto.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'integer' => 'O campo :attribute deve ser um número inteiro.',
            'in' => 'Selecione uma opção válida para :attribute.',
            'decimal' => 'Informe o preço com até duas casas decimais.',
            'preco.min' => 'O preço deve ser maior que zero.',
            'duracao_minutos.min' => 'A duração deve ser de pelo menos um minuto.',
            'estoque.min' => 'O estoque deve ser igual ou maior que zero.',
            'max' => 'O campo :attribute deve ter até :max caracteres.',
            'preco.max' => 'O preço máximo é R$ 99.999.999,99.',
            'duracao_minutos.max' => 'Informe uma duração de até :max minutos.',
            'estoque.max' => 'Informe uma quantidade de até :max unidades.',
        ];
    }

    public function attributes(): array
    {
        return [
            'descricao' => 'descrição',
            'preco' => 'preço',
            'duracao_minutos' => 'duração em minutos',
            'estoque' => 'quantidade em estoque',
        ];
    }
}
