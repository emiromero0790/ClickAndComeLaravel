<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurantes', function (Blueprint $table) {
            $table->unsignedBigInteger('id_usuario_dueno')->nullable()->after('id_restaurante');

            $table->foreign('id_usuario_dueno')
                  ->references('id_usuario')
                  ->on('usuarios')
                  ->onDelete('set null'); 
        });
    }

    public function down(): void
    {
        Schema::table('restaurantes', function (Blueprint $table) {
            $table->dropForeign(['id_usuario_dueno']);
            $table->dropColumn('id_usuario_dueno');
        });
    }
};
