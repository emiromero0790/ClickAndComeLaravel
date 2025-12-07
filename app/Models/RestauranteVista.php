<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestauranteVista extends Model
{
    protected $table = 'restaurantes_vista'; // Nombre de la vista

    public $timestamps = false; // Las vistas no tienen timestamps

    protected $primaryKey = 'id_restaurante';
    public $incrementing = true;

    protected $fillable = [
        'id_restaurante',
        'nombre',
        'direccion',
        'telefono',
        'calificacion_promedio',
        'incluir_en_auto_seleccion',
        'activo',
        'fecha_creacion',
    ];
}
