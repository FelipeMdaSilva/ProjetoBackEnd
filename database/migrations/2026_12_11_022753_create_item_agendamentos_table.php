<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamento_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agendamento_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_catalogo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('nome', 120);
            $table->string('tipo', 10);
            $table->decimal('preco_unitario', 10, 2);
            $table->integer('duracao_minutos')->nullable();
            $table->timestamps();

            $table->index('agendamento_id');
            $table->index('item_catalogo_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamento_itens');
    }
};
