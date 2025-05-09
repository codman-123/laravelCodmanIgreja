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
    Schema::create('nivel_acessos', function (Blueprint $table) {  // Alterado para nivel_acessos
        $table->id();
        $table->string("nome")->unique();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('nivel_acessos');  // Agora corresponde ao up()
}
};
