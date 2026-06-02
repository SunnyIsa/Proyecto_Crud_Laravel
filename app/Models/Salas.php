<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salas extends Model
{
    protected $fillable=[
        'nombre',
        'capacidad',
    ];
    public function hospitalizaciones()
    {
        return $this->hasMany(Hospitalizaciones::class, 'sala_id');
    }
}
