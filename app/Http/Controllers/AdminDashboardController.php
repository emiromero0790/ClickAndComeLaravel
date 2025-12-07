<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Restaurante;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        $restaurantes = Restaurante::all();
        $estadisticas = [
            'mas_visitados' => [],
            'mejor_calificados' => $restaurantes->sortByDesc('calificacion_promedio')->take(5),
            'balance_pagos' => 0,
        ];

        return view('admin.dashboard', compact('usuarios', 'restaurantes', 'estadisticas'));
    }
}
