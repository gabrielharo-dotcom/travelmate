<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->default(2);
            $table->string('telefono')->nullable();
            $table->string('pais')->nullable();
            $table->string('foto_perfil')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->timestamp('premium_until')->nullable();

            $table->foreign('role_id')
                  ->references('id')->on('roles')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn([
                'role_id', 'telefono', 'pais',
                'foto_perfil', 'fecha_nacimiento', 'premium_until'
            ]);
        });
    }
};
