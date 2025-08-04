<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Consumibles extends Model
{
    use HasFactory;

    protected $table = 'consumibles';

    protected $primaryKey = 'id_consumible';

    protected $fillable = [
        'descripcion',
    ];
}
