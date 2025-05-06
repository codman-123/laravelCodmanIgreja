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
            $table->text("tipo_de_avaliacao");
            $table->string("disciplina_id")->references("id")->on("disciplinas");
            $table->string("aluno_id")->references("id")->on("alunos");
            $table->string("professor_id")->references("id")->on("users");
            $table->boolean('status')->default(false);
            $table->foreignId('sede_id')->references('id')->on("sedes");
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
