<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Reservacion;
use App\Models\User;
use App\Models\Restaurante;
use Carbon\Carbon;

class ReservacionesSeeder extends Seeder
{
    public function run(): void
    {
        $cliente = User::where('email', 'cliente@app.com')->first();
        $dueno = User::where('email', 'dueno@app.com')->first();

        if (!$cliente || !$dueno) {
            return;
        }

        $restauranteDelDueno = $dueno->restaurantes()->first();

        if ($restauranteDelDueno) {
            Reservacion::create([
                'id_usuario' => $cliente->id_usuario,
                'id_restaurante' => $restauranteDelDueno->id_restaurante,
                'fecha_hora' => Carbon::now()->addDays(1)->setTime(20, 0, 0), 
                'cantidad_personas' => 2,
                'estado' => 'pendiente'
            ]);
        }
    }
}
