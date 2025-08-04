<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Equipos extends Model
{
     use HasFactory;

    protected $table = 'equipos';

    protected $primaryKey = 'id_equipo';

    protected $fillable = [
        'ip',
        'marca',
        'numero_serie',
        'procesador',
        'memoria',
        'disco_duro_tipo',
        'tamaño_disco',
        'sistema_operativo',
        'id_categoria',

    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }
}
