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
            $table->string('nome_completo');
            $table->string('bi');
            $table->date('nascimento');
            $table->string('endereco');
            $table->string('telefone');
            $table->string('tipo');
            $table->string('status');
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->foreignId('nivel_acesso_id')->references('id')->on("niveis_acesso");
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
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
