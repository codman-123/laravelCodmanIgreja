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
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();
            $table->string("nome")->unique();
            $table->text("descricao");
            $table->date("data_inicio");
            $table->date("data_fim");
            $table->time("horario_inicio");
            $table->time("horario_fim");
            $table->string("local")->nullable();
            $table->foreignId("sede_id")->references("id")->on("sedes");
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
