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
        Schema::create('solicitacoes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('status',["pendente","aceite","rejeitada"]);
            $table->foreignId('destinatario_id')->references('id')->on("users")->onDelete("Cascade");
            $table->foreignId('emissor_id')->references('id')->on("users")->onDelete("Cascade");
            $table->foreignId('departamento_id')->references('id')->on("departamentos")->onDelete("Cascade");
            $table->foreignId('sede_id')->references('id')->on("sedes")->onDelete("Cascade");
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitacoes');
    }
};
