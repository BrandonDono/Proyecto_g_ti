<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class UsuarioEquipo extends Model
{
    use HasFactory;

    protected $table = 'usuario_equipo';

    protected $primaryKey = 'id_usuario_equipo';

    protected $fillable = [
        'id_usuario',
        'id_equipo',
    ];

    public function usuarios()
    {
        return $this->belongsTo(Usuarios::class, 'id_usuario', 'id_usuario');
    }

    public function equipos()
    {
        return $this->belongsTo(Equipos::class, 'id_equipo', 'id_equipo');
    }
}
