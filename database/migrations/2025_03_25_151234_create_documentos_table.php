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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->text("descricao");
            $table->string("tipo");
            $table->string("path");
            $table->foreignId("curso_id")->references('id')->on("cursos");
            $table->foreignId("disciplina_id")->references('id')->on("disciplinas");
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
        Schema::dropIfExists('documentos');
    }
};
