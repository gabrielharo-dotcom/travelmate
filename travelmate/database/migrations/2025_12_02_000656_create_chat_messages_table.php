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
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('session_id', 100)->index(); // Para identificar sesiones de usuarios no autenticados
            $table->enum('sender_type', ['user', 'ai']); // Quién envió el mensaje
            $table->text('message'); // El contenido del mensaje
            $table->string('ip_address', 45)->nullable(); // IP del usuario
            $table->string('user_agent')->nullable(); // Navegador del usuario
            $table->timestamps();

            // Índice compuesto para búsquedas eficientes
            $table->index(['session_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
