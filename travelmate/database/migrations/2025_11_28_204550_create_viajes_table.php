<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viajes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('destino_id')->nullable();
            $table->text('descripcion')->nullable();
            $table->integer('duracion_dias')->nullable();
            $table->decimal('presupuesto', 10, 2)->nullable();
            $table->longText('recomendaciones_ia')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('destino_id')->references('id')->on('destinos')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
