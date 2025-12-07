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
        Schema::create('restaurantes', function (Blueprint $table) {
            $table->id('id_restaurante');
            $table->string('nombre', 150);
            $table->text('direccion')->nullable();
            $table->string('telefono', 20)->nullable();
            $table->decimal('calificacion_promedio', 3, 2)->default(0.00);
            $table->boolean('incluir_en_auto_seleccion')->default(true);
            $table->boolean('activo')->default(true);
            $table->timestampTz('fecha_creacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurantes');
    }
};
