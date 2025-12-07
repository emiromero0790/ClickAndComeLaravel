<?php

namespace App\Http\Controllers;

use App\Models\Restaurante;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminRestauranteController extends Controller
{
    public function create()
    {
        $duenos = User::role('dueno')->get();
        return view('admin.restaurantes.create', compact('duenos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string',
            'telefono' => 'nullable|string|max:20',
            'imagen_url' => 'required|string',
            'tipo_comida' => 'required|string|max:100',
            'rango_precio' => 'required|string|max:10',
            'ciudad' => 'required|string|max:100',
            'calificacion_promedio' => 'nullable|numeric|min:0|max:5',
            'id_usuario_dueno' => 'nullable|exists:usuarios,id_usuario',
            'descripcion' => 'nullable|string',
            'activo' => 'nullable',
            'incluir_en_auto_seleccion' => 'nullable',
        ]);

        $restaurante = new Restaurante();
        $restaurante->fill($data);
        $restaurante->activo = $request->has('activo') ? true : false;
        $restaurante->incluir_en_auto_seleccion = $request->has('incluir_en_auto_seleccion') ? true : false;
        $restaurante->fecha_creacion = Carbon::now();

        $restaurante->save();

        return redirect()->route('admin.dashboard')->with('success', 'Restaurante creado correctamente.');
    }

    public function edit($id)
    {
        $restaurante = Restaurante::findOrFail($id);
        $duenos = User::role('dueno')->get();
        return view('admin.restaurantes.edit', compact('restaurante', 'duenos'));
    }

    public function update(Request $request, $id)
    {
        $restaurante = Restaurante::findOrFail($id);

        $data = $request->validate([
            'nombre' => 'required|string|max:150',
            'direccion' => 'required|string',
            'telefono' => 'nullable|string|max:20',
            'imagen_url' => 'required|string',
            'tipo_comida' => 'required|string|max:100',
            'rango_precio' => 'required|string|max:10',
            'ciudad' => 'required|string|max:100',
            'calificacion_promedio' => 'nullable|numeric|min:0|max:5',
            'id_usuario_dueno' => 'nullable|exists:usuarios,id_usuario',
            'descripcion' => 'nullable|string',
            'activo' => 'nullable',
            'incluir_en_auto_seleccion' => 'nullable',
        ]);

        $restaurante->fill($data);
        $restaurante->activo = $request->boolean('activo');
        $restaurante->incluir_en_auto_seleccion = $request->boolean('incluir_en_auto_seleccion');

        $restaurante->save();

        return redirect()->route('admin.dashboard')->with('success', 'Restaurante actualizado correctamente.');
    }

    public function toggleActivo($id)
    {
        $restaurante = Restaurante::findOrFail($id);
        $restaurante->activo = !$restaurante->activo;
        $restaurante->save();

        $mensaje = $restaurante->activo ? 'Restaurante activado correctamente' : 'Restaurante desactivado correctamente';

        return redirect()->route('admin.dashboard')->with('success', $mensaje);
    }
}
