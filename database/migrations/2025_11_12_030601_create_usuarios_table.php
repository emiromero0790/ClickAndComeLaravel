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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario'); // PK
            $table->string('nombre', 100);
            $table->string('email', 255)->unique();
            $table->string('password_hash', 255);
            $table->string('telefono', 20)->nullable();
            $table->string('rol', 10)->default('cliente');
            $table->boolean('esta_bloqueado')->default(false);
            $table->timestampTz('fecha_creacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
