<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Particular extends Model
{
        public function habitacion()
    {
        return $this->belongsToMany(Habitacion::class)
            ->withPivot('fecha_ini', 'fecha_fin')
            ->withTimestamps();
    }
}
