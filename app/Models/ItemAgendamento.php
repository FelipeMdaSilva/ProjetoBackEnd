<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemAgendamento extends Model
{
    protected $table = 'agendamento_itens';

    protected $fillable = ['item_catalogo_id', 'nome', 'tipo', 'preco_unitario', 'duracao_minutos'];

    protected function casts(): array
    {
        return ['preco_unitario' => 'decimal:2'];
    }

    public function itemCatalogo(): BelongsTo
    {
        return $this->belongsTo(ItemCatalogo::class);
    }
}
