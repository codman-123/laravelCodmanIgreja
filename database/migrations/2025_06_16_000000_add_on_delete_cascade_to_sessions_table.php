<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            // Remover a chave estrangeira existente, se houver
            $table->dropConstrainedForeignId('user_id');

            // Adicionar a chave estrangeira novamente com onDelete('cascade')
            $table->foreignId('user_id')->nullable()->index()->constrained('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            // Reverter: remover a chave estrangeira com cascata
            $table->dropConstrainedForeignId('user_id');

            // Adicionar a chave estrangeira original (sem cascata)
            $table->foreignId('user_id')->nullable()->index()->constrained('users');
        });
    }
}; 