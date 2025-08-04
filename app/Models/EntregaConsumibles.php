<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntregaConsumibles extends Model
{
    protected $table = 'entrega_consumibles';

    protected $primaryKey = 'id_entrega_consumible';

    protected $fillable = [
        'id_consumible',
        'id_usuario_equipo',
        'fecha_entrega',
        'cantidad_entregada',
    ];

    public function consumible()
    {
        return $this->belongsTo(Consumibles::class, 'id_consumible', 'id_consumible');
    }

    public function usuario_equipo()
    {
        return $this->belongsTo(UsuarioEquipo::class, 'id_usuario_equipo', 'id_usuario_equipo');
    }
}
