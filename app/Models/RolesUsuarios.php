<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RolesUsuarios extends Model
{
    use HasFactory;

    protected $table = 'roles_usuarios';

    protected $primaryKey = 'id_rol';

    protected $fillable = [
        'tipo_rol',
    ];
}
