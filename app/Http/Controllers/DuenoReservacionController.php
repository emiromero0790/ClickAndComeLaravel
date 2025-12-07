<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservacion;

class DuenoReservacionController extends Controller
{
    public function confirmar($id)
    {
        $reservacion = Reservacion::findOrFail($id);

        $reservacion->estado = 'asistio';
        $reservacion->save();

        return redirect()->back()->with('success', 'Asistencia confirmada correctamente.');
    }

    public function reportar($id)
    {
        $reservacion = Reservacion::findOrFail($id);

        $reservacion->estado = 'no_asistio';
        $reservacion->save();

        return redirect()->back()->with('success', 'Se ha marcado como no asistió.');
    }
}
