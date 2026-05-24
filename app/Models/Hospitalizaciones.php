<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospitalizaciones extends Model
{
    protected $fillable=[
        'paciente_id',
        'fecha_ingreso',
        'fecha_alta',
        'sala_id',
    ];
}
