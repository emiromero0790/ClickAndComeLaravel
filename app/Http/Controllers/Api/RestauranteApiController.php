<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Restaurante;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RestauranteApiController extends Controller
{
    public function index()
    {
        return response()->json(Restaurante::where('activo', true)->get());
    }

    public function store(Request $request)
    {

        $request->validate([
            'nombre' => 'required',
            'tipo_comida' => 'required',
            'ciudad' => 'required'
        ]);

        $restaurante = new Restaurante();
        $restaurante->fill($request->all());
        $restaurante->fecha_creacion = Carbon::now();
        $restaurante->save();

        return response()->json($restaurante, 201); 
    }

    public function destroy($id)
    {
        $restaurante = Restaurante::findOrFail($id);
        $restaurante->delete();
        return response()->json(['message' => 'Eliminado'], 200);
    }
}
