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
        $table->foreignId('nota_id')->constrained('notas'); // Referência à tabela de notas
        $table->text('descricao');
        $table->date('data_avaliacao');
        $table->foreignId('tipo_avaliacao_id')->constrained('tipo_avaliacoes'); // Referência à tabela de tipos de avaliação
        $table->boolean('status')->default(true);
        $table->foreignId('sede_id')->constrained('sedes');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('professor_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('turma_id')->constrained('turmas')->onDelete('cascade');
        $table->foreignId('curso_id')->constrained('cursos');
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
