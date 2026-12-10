<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Piso extends Model
{
    protected $table = 'pisos';

    protected $fillable = ['nombre', 'descripcion'];

    public function habitaciones()
    {
        return $this->hasMany(Habitacion::class, 'piso_id');
    }
}
