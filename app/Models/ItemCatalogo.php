<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCatalogo extends Model
{
    use HasFactory;

    protected $table = 'item_catalogos';

    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'status',
        'duracao_minutos',
        'estoque',
    ];

    protected function casts(): array
    {
        return ['preco' => 'decimal:2'];
    }
}
