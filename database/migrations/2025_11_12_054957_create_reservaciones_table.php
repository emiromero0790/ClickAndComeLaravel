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
        Schema::create('reservaciones', function (Blueprint $table) {
            $table->id('id_reservacion');

            $table->unsignedBigInteger('id_usuario');
            $table->unsignedBigInteger('id_restaurante');

            $table->timestampTz('fecha_hora'); //
            $table->integer('cantidad_personas')->default(1);
            $table->string('estado', 20)->default('pendiente');

            $table->foreign('id_usuario')
                  ->references('id_usuario')
                  ->on('usuarios')
                  ->onDelete('restrict');

            $table->foreign('id_restaurante')
                  ->references('id_restaurante')
                  ->on('restaurantes')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservaciones');
    }
};
