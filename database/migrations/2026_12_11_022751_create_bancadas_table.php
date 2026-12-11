<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bancadas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 80)->unique();
            $table->timestamps();
        });

        DB::table('bancadas')->insert([
            ['nome' => 'Bancada 1', 'created_at' => now(), 'updated_at' => now()],
            ['nome' => 'Bancada 2', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bancadas');
    }
};
