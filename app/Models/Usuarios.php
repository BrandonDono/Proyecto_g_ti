<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Usuarios extends Model
{
     use HasFactory;

    protected $table = 'usuarios';

    protected $primaryKey = 'id_usuario';

    protected $fillable = [
        'nombre',
        'departamento',
        'correo',
        'procesador',
        'memoria',
        'contraseña',
        'id_rol',
    ];

    public function rolusuario()
{
    return $this->belongsTo(\App\Models\RolesUsuarios::class, 'id_rol', 'id_rol');
}


}
