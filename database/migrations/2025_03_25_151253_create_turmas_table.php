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
            $table->string("descricao")->nullable();
            $table->date("data_inicio");
            $table->date("data_fim")->nullable();
            $table->time('horario_inicio');
            $table->time('horario_fim');
            $table->foreignId("user_id")->references("id")->on("users")->onDelete('cascade');
            $table->foreignId("sede_id")->references("id")->on("sedes")->onDelete('cascade');
            $table->foreignId("submodulo_id")->references("id")->on("submodulos")->onDelete('cascade');
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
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
