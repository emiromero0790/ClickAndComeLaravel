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
        Schema::table('restaurantes', function (Blueprint $table) {
            $table->string('imagen_url')->nullable()->after('telefono');
            $table->string('tipo_comida', 100)->nullable()->after('imagen_url');
            $table->string('rango_precio', 10)->nullable()->after('tipo_comida'); // Para "$", "$$", "$$$"
            $table->string('ciudad', 100)->nullable()->after('rango_precio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurantes', function (Blueprint $table) {
            //
        });
    }
};
