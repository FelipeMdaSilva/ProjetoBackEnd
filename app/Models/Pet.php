<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pet extends Model
{
    use HasFactory;

    protected $table = 'pets';

    /** Lista os campos que create e update podem preencher em conjunto. */
    protected $fillable = ['tutor_id', 'nome', 'especie', 'raca', 'porte'];

    /** Cada pet pertence a um tutor. O Eloquent usa tutor_id para localizar o responsável. */
    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    /** Um pet pode ter vários atendimentos no histórico. */
    public function agendamentos(): HasMany
    {
        return $this->hasMany(Agendamento::class);
    }
}
