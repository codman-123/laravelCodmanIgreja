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
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->string("nota");
            $table->text("descricao");
            $table->date("data_avaliacao");
            $table->text("tipo_avaliacao");
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->foreignId('user_id')->references('id')->on("users")->onDelete('cascade');
            $table->foreignId('turma_id')->references('id')->on("turmas")->onDelete('cascade');
            $table->foreignId('curso_id')->references('id')->on("cursos");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacaos');
    }
};
