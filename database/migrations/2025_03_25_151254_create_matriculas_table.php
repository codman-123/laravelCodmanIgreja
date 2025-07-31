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
            $table->date("data_matricula")->nullable();
            $table->foreignId('user_id')->references('id')->on("users")->onDelete('cascade');
            $table->foreignId('turma_id')->references('id')->on("turmas")->onDelete('cascade');
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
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
