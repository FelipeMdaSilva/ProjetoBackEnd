<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained();
            $table->foreignId('bancada_id')->constrained();
            $table->dateTime('inicio');
            $table->dateTime('fim');
            $table->string('status', 15)->default('pendente');
            $table->decimal('valor_total', 12, 2);
            $table->timestamps();

            $table->index(['bancada_id', 'inicio', 'fim']);
            $table->index('pet_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
