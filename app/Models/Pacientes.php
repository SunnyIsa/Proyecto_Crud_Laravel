<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pacientes extends Model
{
    protected $fillable=[
        'nombre',
        'apellido',
        'diagnostico',
    ];
    public function hospitalizaciones()
    {
        return $this->hasMany(Hospitalizaciones::class, 'paciente_id');
    }
}
