<?php

namespace App\Http\Resources;

use App\Models\ItemAgendamento;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AgendamentoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'pet' => new PetResource($this->whenLoaded('pet')),
            'bancada' => new BancadaResource($this->whenLoaded('bancada')),
            'inicio' => $this->inicio->toIso8601String(),
            'fim' => $this->fim->toIso8601String(),
            'status' => $this->status,
            'valor_total' => $this->valor_total,
            'itens' => $this->whenLoaded('itens', fn () => $this->itens->map(fn (ItemAgendamento $item) => [
                'item_catalogo_id' => $item->item_catalogo_id,
                'nome' => $item->nome,
                'tipo' => $item->tipo,
                'preco_unitario' => $item->preco_unitario,
                'duracao_minutos' => $item->duracao_minutos,
            ])),
        ];
    }
}
