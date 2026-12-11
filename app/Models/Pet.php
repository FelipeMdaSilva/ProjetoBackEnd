<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    use HasFactory;

    protected $table = 'pets';

    protected $fillable = ['tutor_id', 'nome', 'especie', 'raca', 'porte'];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }
}
