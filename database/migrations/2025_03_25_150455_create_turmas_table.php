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
        Schema::create('turmas', function (Blueprint $table) {
            $table->id();
            $table->string("nome");
            $table->integer("capacidade");
            $table->time("horario_inicio");
            $table->time("horario_fim");
            $table->foreignId("sede_id")->references("id")->on("sedes");
            $table->foreignId("curso_id")->references("id")->on("cursos");
            $table->foreignId("professor_id")->references("id")->on("users");
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('turmas');
    }
};
