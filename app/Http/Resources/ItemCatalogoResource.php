<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemCatalogoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'categoria' => $this->categoria,
            'preco' => $this->preco,
            'status' => $this->status,
            'duracao_minutos' => $this->duracao_minutos,
            'estoque' => $this->estoque,
        ];
    }
}
