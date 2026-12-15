<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            // A chave estrangeira exige que tutor_id aponte para um registro existente em tutores.
            $table->foreignId('tutor_id')->constrained('tutores');
            $table->string('nome', 120);
            $table->string('especie', 50);
            $table->string('raca', 80);
            $table->string('porte', 30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
