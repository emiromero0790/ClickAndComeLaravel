<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Reservacion;
use App\Models\User;

class DuenoDashboardController extends Controller
{
    public function index()
    {
        $dueno = Auth::user();
        $idsRestaurantesDelDueno = $dueno->restaurantes()->pluck('id_restaurante');
        $reservaciones = Reservacion::whereIn('id_restaurante', $idsRestaurantesDelDueno)
                                    ->with(['usuario', 'restaurante'])
                                    ->orderBy('fecha_hora', 'desc')
                                    ->get();

        return view('dueno.dashboard', compact('reservaciones'));
    }

    public function confirmarAsistencia(Reservacion $reservacion)
    {
        $reservacion->estado = 'asistio';
        $reservacion->save();

        return back()->with('success', 'Asistencia confirmada.');
    }

    public function reportarInasistencia(Reservacion $reservacion)
    {
        $reservacion->estado = 'no_asistio';
        $reservacion->save();

        $usuario = $reservacion->usuario;
        if ($usuario) {
            $usuario->esta_bloqueado = true;
            $usuario->save();
        }

        return back()->with('success', 'Inasistencia reportada y usuario bloqueado.');
    }
}
