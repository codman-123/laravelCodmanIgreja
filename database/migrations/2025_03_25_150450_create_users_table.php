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
            $table->string('s_nome');
            $table->string('sobrenome');
            $table->string('bi');
            $table->date('nascimento');
            $table->string('endereco');
            $table->bigInteger('telefone');
            $table->string('tipo');
            $table->boolean('status')->default(false);
            $table->foreignId('sede_id')->references('id')->on("sedes");
            $table->foreignId('nivel_acesso_id')->references('id')->on("nivel_acessos");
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
