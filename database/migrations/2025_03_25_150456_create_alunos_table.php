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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('s_nome');
            $table->string('sobrenome');
            $table->string('email')->unique();
            $table->string('bi')->unique();
            $table->bigInteger('telefone')->unique();
            $table->string('password');
            $table->string('data_nascimento');
            $table->string('tipo');
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->boolean('status')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
