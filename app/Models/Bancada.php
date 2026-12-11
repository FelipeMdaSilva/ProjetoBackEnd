<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bancada extends Model
{
    use HasFactory;

    protected $table = 'bancadas';

    protected $fillable = ['nome'];
}
