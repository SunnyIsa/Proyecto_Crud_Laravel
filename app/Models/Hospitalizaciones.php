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
    public function paciente()
    {
        return $this->belongsTo(Pacientes::class, 'paciente_id');
    }

    public function sala()
    {
        return $this->belongsTo(Salas::class, 'sala_id');
    }
}
