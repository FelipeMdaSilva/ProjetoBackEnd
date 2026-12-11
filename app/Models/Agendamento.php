<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agendamento extends Model
{
    use HasFactory;

    public const STATUS = [
        'pendente' => 'Pendente',
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    protected $table = 'agendamentos';

    protected $fillable = ['pet_id', 'bancada_id', 'inicio', 'fim', 'status', 'valor_total'];

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fim' => 'datetime',
            'valor_total' => 'decimal:2',
        ];
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function bancada(): BelongsTo
    {
        return $this->belongsTo(Bancada::class);
    }

    public function itens(): HasMany
    {
        return $this->hasMany(ItemAgendamento::class);
    }

    public function proximosStatus(): array
    {
        return match ($this->status) {
            'pendente' => ['confirmado', 'cancelado'],
            'confirmado' => ['concluido', 'cancelado'],
            default => [],
        };
    }
}
