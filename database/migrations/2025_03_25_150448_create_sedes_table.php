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
        Schema::create('sedes', function (Blueprint $table) {
            $table->id();
            $table->string("nome");
            $table->string("telefone")->unique();
            $table->string("email")->unique();
            $table->date("data_fundacao");
            $table->string("capacidade_de_alunos");
            $table->foreignId("provincia_id")->references("id")->on("provincias");
            $table->boolean('status')->default(false);
            $table->string("tipo");
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['provincia_id', 'nome']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sedes');
    }
};
