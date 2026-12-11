<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_catalogos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 120);
            $table->text('descricao');
            $table->string('tipo', 10);
            $table->string('categoria', 80);
            $table->decimal('preco', 10, 2);
            $table->string('status', 10);
            $table->integer('duracao_minutos')->nullable();
            $table->integer('estoque')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_catalogos');
    }
};
