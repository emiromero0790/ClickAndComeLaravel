<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

    if (app()->environment('testing')) {
     return;
    }
        DB::statement("
            CREATE OR REPLACE VIEW restaurante_vista AS
            SELECT
                id_restaurante,
                nombre,
                direccion,
                telefono,
                calificacion_promedio,
                incluir_en_auto_seleccion,
                activo,
                fecha_creacion
            FROM restaurantes
            WHERE activo = TRUE
            ORDER BY calificacion_promedio DESC, nombre ASC;
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

            if (app()->environment('testing')) {
        return;
    }
    
        DB::statement('DROP VIEW IF EXISTS restaurante_vista;');
    }
};
