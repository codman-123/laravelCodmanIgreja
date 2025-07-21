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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sobrenome');
            $table->string('bi')->unique();
            $table->date('data_nascimento');
            $table->enum('genero', ['Masculino', 'Feminino'])->nullable();
            $table->foreignId('municipio_id')->nullable()->constrained('municipios');
            $table->string('telefone');
            $table->foreignId('nivel_acesso_id')->references('id')->on("nivel_acessos");
            $table->foreignId('nivel_academico_id')->nullable()->references('id')->on('nivel_academicos');
            $table->foreignId("sede_id")->references("id")->on("sedes");
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('status', ['ativo', 'inativo'])->default('ativo');
            $table->string('foto_perfil', 2048)->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
