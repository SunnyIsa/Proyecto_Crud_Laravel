<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TiposDiagnostico extends Model
{
    protected $table='tiposdiagnostico';
    protected $fillable=[
        'nombre',
    ];
}
