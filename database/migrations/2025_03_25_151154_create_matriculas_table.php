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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->string("valor")->nullable(true);
            $table->foreignId("aluno_id")->references('id')->on("alunos");
            $table->foreignId("turma_id")->references('id')->on("turmas");
            $table->foreignId("curso_id")->references('id')->on("cursos");
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
