<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;
    const CREATED_AT = 'fecha_creacion';

    protected $fillable = [
        'nombre',
        'email',
        'password_hash',
        'telefono',
        'esta_bloqueado',
    ];

    protected $hidden = [];

    public function restaurantes()
    {
        return $this->hasMany(Restaurante::class, 'id_usuario_dueno', 'id_usuario');
    }

    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }
}
