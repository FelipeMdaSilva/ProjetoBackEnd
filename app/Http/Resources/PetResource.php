<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'especie' => $this->especie,
            'raca' => $this->raca,
            'porte' => $this->porte,
            'tutor' => $this->whenLoaded('tutor', fn () => [
                'id' => $this->tutor->id,
                'nome' => $this->tutor->nome,
            ]),
        ];
    }
}
