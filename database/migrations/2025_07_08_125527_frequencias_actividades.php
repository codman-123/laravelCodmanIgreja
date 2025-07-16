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
        Schema::create('frequencias_actividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on("users")->onDelete('cascade');
            $table->foreignId('sede_id')->references('id')->on("sedes")->onDelete('cascade');
            $table->foreignId('actividade_id')->references('id')->on("actividades")->onDelete('cascade');
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fim')->nullable();
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
            $table->enum('status', ['Presente', 'Ausente'])->nullable();
            $table->text('observacoes')->nullable();
            $table->string('dia_semana')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequencias_actividades');
    }
};
