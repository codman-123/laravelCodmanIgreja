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
        Schema::create('frequencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId("turma_id")->references('id')->on("turmas")->onDelete('cascade');
            $table->foreignId('user_id')->references('id')->on("users")->onDelete('cascade');
            $table->foreignId('sede_id')->references('id')->on("sedes")->onDelete('cascade');
            $table->date('data')->nullable();
            $table->enum('presenca', ['Presente', 'Ausente'])->nullable();
            $table->text('observacoes')->nullable();
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequencias');
    }
};
