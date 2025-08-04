<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mantenimientos extends Model
{
    protected $table = 'mantenimientos';

    protected $primaryKey = 'id_mantenimiento';

    protected $fillable = [
        'descripcion',
        'tipo_mantenimiento',
        'fecha_realizacion',
        'id_usuario_equipo',
        'id_estado',
    ];

    public function estado()
    {
        return $this->belongsTo(Estado::class, 'id_estado', 'id_estado');
    }

    public function usuario_equipo()
    {
        return $this->belongsTo(UsuarioEquipo::class, 'id_usuario_equipo', 'id_usuario_equipo');
    }
}
