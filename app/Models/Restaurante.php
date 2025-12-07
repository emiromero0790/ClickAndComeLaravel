<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurante extends Model
{
    use HasFactory;

    protected $table = 'restaurantes';
    protected $primaryKey = 'id_restaurante';
    public $timestamps = false;
    const CREATED_AT = 'fecha_creacion';

    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
        'imagen_url',
        'tipo_comida',
        'rango_precio',
        'ciudad',
        'calificacion_promedio',
        'activo',
        'incluir_en_auto_seleccion',
        'id_usuario_dueno',
        'descripcion',
    ];


    public function dueno()
    {
        return $this->belongsTo(User::class, 'id_usuario_dueno', 'id_usuario');
    }

    public function reservaciones()
    {
        return $this->hasMany(Reservacion::class, 'id_restaurante', 'id_restaurante');
    }
}
